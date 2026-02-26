<?php

namespace App\Repository;

use App\Models\Homepage;

interface IHomepageRepository
{
    public function get(): Homepage;
    public function update(Homepage $homepage): void;
    public function saveImage(string $fieldKey, string $path): void;
}
