<?php

namespace App\Models\Admin\Story;

final class StoryEventFormErrors
{
    /**
     * @param array<string, string> $sessions
     */
    public function __construct(
        public readonly string $form = '',
        public readonly string $title = '',
        public readonly string $description = '',
        public readonly string $heroImage = '',
        public readonly array $sessions = [],
    ) {}

    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->title !== ''
            || $this->description !== ''
            || $this->heroImage !== ''
            || $this->sessions !== [];
    }

    public function sessionError(string $key): string
    {
        return $this->sessions[$key] ?? '';
    }
}
