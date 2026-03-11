<?php
namespace App\Services\Jazz;

use App\Framework\Database;
use App\Repositories\Jazz\JazzContentRepository;
use App\Repositories\Jazz\JazzEventRepository;
use App\ViewModels\Jazz\JazzIndexViewModel;

final class JazzService
{
    private JazzContentRepository $contentRepo;
    private JazzEventRepository $eventRepo;

    public function __construct()
    {
        $pdo = Database::pdo();
        $this->contentRepo = new JazzContentRepository($pdo);
        $this->eventRepo   = new JazzEventRepository($pdo);
    }

    public function getIndexVM(): JazzIndexViewModel
    {
        $content = $this->contentRepo->getLanding();
        $cards   = $this->eventRepo->getAllCards();

        return new JazzIndexViewModel($content, $cards);
    }
}