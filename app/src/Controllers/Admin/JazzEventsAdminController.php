<?php

namespace App\Controllers\Admin;

use App\Framework\Database;
use App\Repositories\Jazz\JazzEventRepository;

class JazzEventsAdminController
{
    private JazzEventRepository $repo;

    public function __construct()
    {
        $this->repo = new JazzEventRepository(Database::pdo());
    }

    public function index(): void
    {
        //require_admin();

        $events = $this->repo->getAll();

        require __DIR__ . '/../../Views/admin/jazz/index.php';
    }

    public function create(): void
    {
        //require_admin();

        $inputs = [];
        $errors = [];

        require __DIR__ . '/../../Views/admin/jazz/create.php';
    }

    public function store(): void
    {
        //require_admin();
        //require_csrf();

        $errors = [];

        try {
            $this->repo->create($_POST);
        } catch (\Throwable $e) {
            $errors['form'] = 'Failed to create event';
        }

        if ($errors) {
            $inputs = $_POST;
            require __DIR__ . '/../../Views/admin/jazz/create.php';
            return;
        }

        redirect_with('/admin/jazz', ['flash' => 'Event created']);
    }

    public function edit(int $id): void
    {
        //require_admin();

        $event = $this->repo->getById($id);

        if (!$event) {
            http_response_code(404);
            exit('Event not found');
        }

        $errors = [];

        require __DIR__ . '/../../Views/admin/jazz/edit.php';
    }

    public function update(int $id): void
    {
        //require_admin();
        //require_csrf();

        $errors = [];

        try {
            $this->repo->update($id, $_POST);
        } catch (\Throwable $e) {
            $errors['form'] = 'Failed to update event';
        }

        if ($errors) {
            $event = $_POST;
            require __DIR__ . '/../../Views/admin/jazz/edit.php';
            return;
        }

        redirect_with('/admin/jazz', ['flash' => 'Event updated']);
    }

    public function delete(int $id): void
    {
        //require_admin();
        //require_csrf();

        try {
            $this->repo->delete($id);
            redirect_with('/admin/jazz', ['flash' => 'Event deleted']);
        } catch (\Throwable $e) {
            error_log($e->getMessage());
            exit('Delete failed');
        }
    }
}