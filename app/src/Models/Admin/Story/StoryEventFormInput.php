<?php

namespace App\Models\Admin\Story;

use App\Models\Admin\Content\AdminUploadedFile;

final class StoryEventFormInput
{
    /**
     * @param StoryEventSessionInput[] $sessions
     */
    public function __construct(
        public readonly string $title,
        public readonly string $description,
        public readonly string $heroImage,
        public readonly array $sessions,
        public readonly AdminUploadedFile $heroImageUpload = new AdminUploadedFile(),
    ) {}

    public function derivedSlug(): string
    {
        $value = strtolower(trim($this->title));
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        return trim($value, '-');
    }
}
