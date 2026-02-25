<?php

namespace App\Services;

interface IStoryService
{
    public function getStoryContent(): array;

    public function updateTextField(string $sectionKey, string $fieldKey, string $fieldValue, ?string $fieldLabel = null): void;

    public function updateStoryCards(array $postData, array $fileData): void;

    public function updateDetailContent(array $postData, array $fileData): void;

    public function updateDetailHighlights(array $postData, array $fileData): void;

    public function updateDetailGallery(array $postData, array $fileData): void;
}
