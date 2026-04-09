<?php

namespace App\Models\Public\Yummy;

class YummyFilter
{
    /**
     * @param string[] $cuisines
     * @param float[]  $prices
     */
    public function __construct(
        public readonly array $cuisines = [],
        public readonly array $prices   = [],
    ) {}
}
