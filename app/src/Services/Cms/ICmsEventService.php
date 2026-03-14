<?php

namespace App\Services\Cms;

interface ICmsEventService
{
    public function createEvent(array $data, int $createdBy): int;
    public function updateEvent(int $eventId, array $data): void;
    public function updatePageMeta(int $pageId, array $data): void;
    public function updateSection(int $sectionId, array $data): void;
    public function addSection(int $pageId, array $data): int;
    public function deleteSection(int $sectionId): void;
    public function deleteEvent(int $eventId, int $pageId): void;
}
