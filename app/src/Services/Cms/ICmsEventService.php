<?php

namespace App\Services\Cms;

interface ICmsEventService
{
    public function createEvent(array $data, int $createdBy): int;

    public function updateEvent(int $eventId, array $data): bool;

    public function updatePageMeta(int $pageId, array $data): bool;

    public function updateSection(int $sectionId, array $data): bool;

    public function addSection(int $pageId, array $data): int;

    public function deleteSection(int $sectionId): bool;

    public function deleteEvent(int $eventId, int $pageId): bool;
}