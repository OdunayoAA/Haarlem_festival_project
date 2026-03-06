<?php
namespace App\Controllers\Jazz;

use App\Services\Jazz\JazzService;

final class JazzController
{
    private JazzService $service;

    public function __construct()
    {
        $this->service = new JazzService();
    }

    public function index(): void
    {
        $vm = $this->service->getIndexVM();

        require __DIR__ . '/../../Views/jazz/index.php';
    }
    public function detail(): void
    {
        //$vm = $this->service->getIndexVM();

        require __DIR__ . '/../../Views/jazz/event.php';
    }
}