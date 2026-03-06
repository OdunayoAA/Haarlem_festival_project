<?php

namespace App\Repositories;

use App\Models\Homepage;

interface IHomepageRepository
{
    public function get(): Homepage;
    public function update(Homepage $h): void;
    public function updateImage(string $column, string $path): void;
}