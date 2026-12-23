<?php

declare(strict_types=1);

namespace Wonkka;

/**
 * What the generated resources are built on: one request, sent again when
 * it failed on the way, with the API's refusals as a `WonkkaException`. It
 * uses only curl and json, so the SDK has no dependencies.
 */
final class HttpClient
{
    /** The SDK's version, equal to the tag Packagist reads it from. */
    public const VERSION = '1.5.1';

    /** The statuses that say "send it again": nothing was wrong with the request. */
    private const RETRYABLE = [408, 429, 500, 502, 503, 504];

    /** The longest the client waits because the API asked it to, in seconds. */
    private const LONGEST_WAIT = 60.0;

    private string $baseUrl;

    /**
     * The key of each client, kept beside the objects instead of inside
     * them: no dump, export or serialization of a client carries it.
     *
     * @var \WeakMap<self, string>|null
     */
    private static ?\WeakMap $keys = null;

    /** Why the last attempt got no answer, in curl's words. */
    private string $reason = '';

    public function __construct(
        #[\SensitiveParameter] string $apiKey,
        string $baseUrl,
        private float $timeout = 30.0,
        private int $maxRetries = 2,
    ) {
        $scheme = strtolower((string) parse_url($baseUrl, PHP_URL_SCHEME));
        $host = strtolower((string) parse_url($baseUrl, PHP_URL_HOST));
        $local = in_array($host, ['localhost', '127.0.0.1', '[::1]', 'host.docker.internal'], true);
        // Anything else would carry the key in the clear.
        if ($scheme !== 'https' && !($scheme === 'http' && $local)) {
            throw new \InvalidArgumentException('The base URL must use https (http is only for a local address).');
        }
        $this->baseUrl = rtrim($baseUrl, '/');
        self::$keys ??= new \WeakMap();
        self::$keys[$this] = $apiKey;
    }

    /**
     * What a dump of the client shows: never the key.
     *
     * @return array<string, mixed>
     */
    public function __debugInfo(): array
    {
        return [
            'apiKey' => '[redacted]',
            'baseUrl' => $this->baseUrl,
            'timeout' => $this->timeout,
            'maxRetries' => $this->maxRetries,
        ];
    }

    /**
     * An id as one segment of a path. `.` and `..` are refused: a URL reads
     * them as "this folder" and "the one above", however they are encoded,
     * so the request would reach another endpoint.
     */
    public static function pathId(string $id): string
    {
        if ($id === '.' || $id === '..') {
            throw new \InvalidArgumentException(sprintf('"%s" is not an id.', $id));
        }
        return rawurlencode($id);
    }

    /**
     * @param array<string, mixed> $query
     * @param array<string, mixed>|null $body
     * @return array<string, mixed>
     * @throws WonkkaException
     * @throws ConnectionException
     */
    public function request(string $method, string $path, array $query = [], ?array $body = null): array
    {
        $sent = [];
        foreach ($query as $name => $value) {
            if ($value === null) {
                continue;
            }
            // The API reads booleans as JSON writes them.
            $sent[$name] = is_bool($value) ? ($value ? 'true' : 'false') : $value;
        }
        $url = $this->baseUrl . $path;
        if ($sent !== []) {
            $url .= '?' . http_build_query($sent, '', '&', PHP_QUERY_RFC3986);
        }

        $headers = [
            'Authorization: Bearer ' . (self::$keys[$this] ?? ''),
            'User-Agent: wonkka-php/' . self::VERSION,
            'Accept: application/json',
        ];
        $json = null;
        if ($body !== null) {
            // An empty body is an empty object, which PHP would write as a list.
            $json = $body === [] ? '{}' : json_encode($body, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
            $headers[] = 'Content-Type: application/json';
        }
        // One key for every attempt of this call: a write that was applied but
        // whose answer was lost is answered again, never applied twice.
        if (strtoupper($method) !== 'GET') {
            $headers[] = 'Idempotency-Key: ' . self::uuid();
        }

        for ($attempt = 0; ; $attempt++) {
            $answered = $this->send($method, $url, $headers, $json);
            if ($answered === null) {
                if ($attempt < $this->maxRetries) {
                    self::wait($attempt + 1, null);
                    continue;
                }
                throw new ConnectionException('The request to Wonkka got no answer: ' . $this->reason);
            }
            [$status, $text, $received] = $answered;
            $answer = json_decode($text, true);
            if (!is_array($answer)) {
                $answer = [];
            }
            if ($status >= 200 && $status < 300) {
                return $answer;
            }
            $code = is_string($answer['code'] ?? null) ? $answer['code'] : 'server.error';
            $again = in_array($status, self::RETRYABLE, true) || $code === 'idempotency.in_progress';
            if ($again && $attempt < $this->maxRetries) {
                self::wait($attempt + 1, $received['retry-after'] ?? null);
                continue;
            }
            throw new WonkkaException(
                $code,
                is_string($answer['message'] ?? null)
                    ? $answer['message']
                    : sprintf('The request failed with status %d.', $status),
                $status,
                is_string($answer['request_id'] ?? null)
                    ? $answer['request_id']
                    : ($received['x-request-id'] ?? null),
                is_array($answer['issues'] ?? null) ? $answer['issues'] : [],
            );
        }
    }

    /**
     * One attempt: the status, the body and the headers of the answer, or
     * null when there was none.
     *
     * @param list<string> $headers
     * @return array{int, string, array<string, string>}|null
     */
    private function send(string $method, string $url, array $headers, ?string $json): ?array
    {
        $received = [];
        $handle = curl_init($url);
        curl_setopt_array($handle, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT_MS => (int) round($this->timeout * 1000),
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_HEADERFUNCTION => static function ($handle, string $line) use (&$received): int {
                $colon = strpos($line, ':');
                if ($colon !== false) {
                    $received[strtolower(trim(substr($line, 0, $colon)))] = trim(substr($line, $colon + 1));
                }
                return strlen($line);
            },
        ]);
        if ($json !== null) {
            curl_setopt($handle, CURLOPT_POSTFIELDS, $json);
        }
        $text = curl_exec($handle);
        if ($text === false) {
            $this->reason = curl_error($handle);
            curl_close($handle);
            return null;
        }
        $status = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
        curl_close($handle);
        return [$status, (string) $text, $received];
    }

    /** Sleeps before retry number `$retry`: what the API asked, or a growing wait. */
    private static function wait(int $retry, ?string $retryAfter): void
    {
        if ($retryAfter !== null && is_numeric($retryAfter) && (float) $retryAfter >= 0) {
            $seconds = min((float) $retryAfter, self::LONGEST_WAIT);
        } else {
            $ceiling = min(0.5 * 2 ** ($retry - 1), 8.0);
            $seconds = $ceiling * (0.5 + mt_rand() / mt_getrandmax() / 2);
        }
        usleep((int) round($seconds * 1_000_000));
    }

    /** A random UUID, version 4. */
    private static function uuid(): string
    {
        $bytes = random_bytes(16);
        $bytes[6] = chr((ord($bytes[6]) & 0x0f) | 0x40);
        $bytes[8] = chr((ord($bytes[8]) & 0x3f) | 0x80);
        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($bytes), 4));
    }
}
