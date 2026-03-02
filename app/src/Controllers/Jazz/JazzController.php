<?php
namespace App\Controllers\Jazz;

use App\Services\Jazz\JazzService;

final class JazzController
{
    private JazzService $service;

    public function __construct()
    {
        // Keep it consistent with project: build service inside controller
        $this->service = new JazzService();
    }

    public function index(): void
    {
        $vm = $this->service->getIndexViewModel();

        $ViewBag = [
            'vm' => $vm
        ];

        require __DIR__ . '/../../Views/jazz/index.php';
    }

    public function detail(array $vars): void
    {
        $slug = $vars['slug'] ?? '';
        $vm = $this->service->getDetailViewModel($slug);

        if ($vm === null) {
            http_response_code(404);
            $ViewBag = ['error' => 'Jazz event not found'];
            require __DIR__ . '/../Views/Shared/error.php';
            return;
        }

        $ViewBag = [
            'vm' => $vm
        ];

        require __DIR__ . '/../../Views/jazz/detail.php';
    }

    public function ticketModal(array $vars): void
    {
        $sessionId = (int)($vars['id'] ?? 0);
        $vm = $this->service->getTicketModalViewModel($sessionId);

        if ($vm === null) {
            http_response_code(404);
            echo "Ticket modal not found.";
            return;
        }

        $ViewBag = [
            'vm' => $vm
        ];

        require __DIR__ . '/../../Views/jazz/_ticket_modal.php';
    }
}