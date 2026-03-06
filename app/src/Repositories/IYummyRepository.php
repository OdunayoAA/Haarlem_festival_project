<?php

namespace App\Repositories\Interfaces;

interface IYummyRepository
{
    public function getAll(): array;
    public function getById(int $id);
    public function getChefByYummyId(int $id);
    public function getSessionsByYummyId(int $id): array;
    public function getImagesByYummyId(int $id): array;
}