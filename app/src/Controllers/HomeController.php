<?php

namespace App\Controllers;

use App\Framework\Controller;
use App\ViewModels\HomeViewModel;

final class HomeController extends Controller
{
    public function index(array $vars = []): void
    {
        $user = $_SESSION['user'] ?? null;

        $vm = new HomeViewModel($user);

        $this->view('Home/Index', ['model' => $vm]);
    }
}
