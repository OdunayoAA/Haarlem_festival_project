<?php

namespace App\Models\Admin\Event;

final class AdminEventFormErrors
{
    /**
     * @param array<string, string> $sessions
     * @param array<string, string> $media
     */
    public function __construct(
        public readonly string $form = '',
        public readonly string $title = '',
        public readonly string $description = '',
        public readonly string $heroImage = '',
        public readonly string $promoVideoUrl = '',
        public readonly string $promoVideoThumbnail = '',
        public readonly array $sessions = [],
        public readonly array $media = [],
    ) {}

    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->title !== ''
            || $this->description !== ''
            || $this->heroImage !== ''
            || $this->promoVideoUrl !== ''
            || $this->promoVideoThumbnail !== ''
            || $this->sessions !== []
            || $this->media !== [];
    }

    public function sessionError(string $key): string
    {
        return $this->sessions[$key] ?? '';
    }

    public function mediaError(string $key): string
    {
        return $this->media[$key] ?? '';
    }
}
