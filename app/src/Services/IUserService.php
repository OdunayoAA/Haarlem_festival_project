<?php
namespace App\Services;

use App\Models\User;

interface IUserService
{
    /** @return User[] */
    public function all(): array;

    public function find(int $id): User;
    public function getProfile(int $userId): User;

    public function create(array $post): void;
    public function update(int $id, array $post): void;
    public function delete(int $id): void;

}
