<?php

declare(strict_types=1);

namespace Wonkka;

final class Paginator
{
    /**
     * Every item of a list, page after page:
     * `foreach (Paginator::each($wonkka->products->list(...), ['limit' => 100]) as $product)`.
     *
     * @param callable(array<string, mixed>): array<string, mixed> $list
     * @param array<string, mixed> $query
     * @return \Generator<int, array<string, mixed>>
     */
    public static function each(callable $list, array $query = []): \Generator
    {
        while (true) {
            $page = $list($query);
            // One by one, so the keys keep counting across pages.
            foreach ($page['data'] as $item) {
                yield $item;
            }
            // The events feed keeps its cursor on an empty page: nothing is left.
            if (empty($page['next_cursor']) || $page['data'] === []) {
                return;
            }
            $query['cursor'] = $page['next_cursor'];
        }
    }
}
