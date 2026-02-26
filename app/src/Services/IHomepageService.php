<?php

namespace App\Services;

use App\Models\Homepage;

interface IHomepageService
{
    public function get(): Homepage;
    public function update(array $postData, array $fileData): void;
}
