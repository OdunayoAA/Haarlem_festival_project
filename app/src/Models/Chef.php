<?php

namespace App\Models;

class Chef {
    public function __construct(
        public readonly int     $id,
        public readonly string  $name,
    ) {}
}