<?php

declare(strict_types=1);

namespace Wonkka;

/** A request the API refused. Branch on `errorCode`, never on the message. */
class WonkkaException extends \RuntimeException
{
    /**
     * @param list<array{path: string, message: string}> $issues
     */
    public function __construct(
        public readonly string $errorCode,
        string $message,
        public readonly int $status,
        public readonly ?string $requestId,
        public readonly array $issues,
    ) {
        parent::__construct($message);
    }
}
