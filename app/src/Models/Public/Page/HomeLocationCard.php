<?php

namespace App\Models\Public\Page;

final class HomeLocationCard
{
    /**
     * @param string[] $tags
     */
    public function __construct(
        public readonly int $id,
        public readonly string $name,
        public readonly string $address,
        public readonly ?float $lat,
        public readonly ?float $lng,
        public readonly array $tags,
    ) {}
}
