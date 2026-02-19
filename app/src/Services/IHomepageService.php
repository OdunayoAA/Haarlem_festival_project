<?php

namespace App\Services;

use App\Models\HomePage;

interface IHomepageService
{
    public function get(): Homepage;
    public function update(array $post, array $files): void;
}