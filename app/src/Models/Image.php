<?php

namespace App\Models;

class Image {
    public function __construct(
        public readonly int     $id,
        public readonly string  $fileName,
        public readonly string  $imageType,
    ) {}
}