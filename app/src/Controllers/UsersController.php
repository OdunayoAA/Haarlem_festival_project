<?php
namespace App\Controllers;

use App\Framework\Controller;
use App\Services\IUserService;
use App\Services\UserService;
use App\ViewModels\UsersViewModel;

final class UsersController extends Controller
{
    private IUserService $svc;

    public function __construct()
    { $this->svc = UserService::createDefault(); }

    public function dashboard(array $vars = []): void
    {
        $this->requireLogin();
        try {
            $u = $this->svc->getProfile($this->uid());
            $this->view('users/profile', ['model' => UsersViewModel::forProfile($u)]);
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $this->view('users/profile', ['model' => UsersViewModel::forProfile($_SESSION['user'] ?? null)]);
        }
    }

    public function index(array $vars = []): void
    {
        $this->admin();
        $this->view('users/index', ['model' => UsersViewModel::forIndex($this->svc->all())]);
    }

    public function createForm(array $vars = []): void
    {
        $this->admin();
        $this->view('users/create', ['model' => UsersViewModel::forCreate()]);
    }

    public function create(array $vars = []): void
    {
        $this->admin();
        try {
            $this->svc->create($_POST);
            $this->ok('/users', 'User created');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $vm = UsersViewModel::forCreate();
            $vm->fillFromPost($_POST);
            $this->view('users/create', ['model' => $vm]);
        }
    }

    public function editForm(array $vars = []): void
    {
        $this->admin();
        try {
            $u = $this->svc->find((int)($vars['id'] ?? 0));
            $this->view('users/edit', ['model' => UsersViewModel::forEdit($u)]);
        } catch (\Throwable $t) {
            $this->ok('/users', $t->getMessage());
        }
    }

    public function update(array $vars = []): void
    {
        $this->admin();
        try {
            $this->svc->update((int)($vars['id'] ?? 0), $_POST);
            $this->ok('/users', 'User updated');
        } catch (\Throwable $t) {
            $this->error($t->getMessage());
            $this->editForm($vars);
        }
    }

    public function delete(array $vars = []): void
    {
        $this->admin();
        try {
            $this->svc->delete((int)($vars['id'] ?? 0));
            $this->ok('/users', 'User deleted');
        } catch (\Throwable $t) {
            $this->ok('/users', $t->getMessage());
        }
    }

    private function admin(): void
    { $this->requireRole('admin'); }

    private function uid(): int
    { return (int)($_SESSION['user']['id'] ?? 0); }
}
