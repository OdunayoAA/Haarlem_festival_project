<?php

namespace App\Controllers;

use App\Framework\Controller;

final class YummyController extends Controller
{
    public function HomePage(array $vars = []): void
    {        $user = $_SESSION['user'] ?? null;
        $this->view('events/Yummy/HomePage', ['model' => $user]);
    }
}