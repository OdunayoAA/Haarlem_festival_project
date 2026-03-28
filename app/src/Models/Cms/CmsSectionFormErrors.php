<?php

namespace App\Models\Cms;

final class CmsSectionFormErrors
{
    /**
     * @param array<string, string> $structured
     */
    public function __construct(
        public readonly string $form = '',
        public readonly string $sectionType = '',
        public readonly string $sortOrder = '',
        public readonly string $title = '',
        public readonly string $subtitle = '',
        public readonly string $labelText = '',
        public readonly string $buttonText = '',
        public readonly string $buttonUrl = '',
        public readonly string $imageFile = '',
        public readonly array $structured = [],
    ) {}

    // Tells the controller whether the section form has any validation problems to show.
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->sectionType !== ''
            || $this->sortOrder !== ''
            || $this->title !== ''
            || $this->subtitle !== ''
            || $this->labelText !== ''
            || $this->buttonText !== ''
            || $this->buttonUrl !== ''
            || $this->imageFile !== ''
            || $this->structured !== [];
    }

    // Returns the first section validation message that should be shown for the current block.
    public function firstMessage(): string
    {
        foreach ([
            $this->form,
            $this->sectionType,
            $this->sortOrder,
            $this->title,
            $this->subtitle,
            $this->labelText,
            $this->buttonText,
            $this->buttonUrl,
            $this->imageFile,
        ] as $message) {
            if ($message !== '') {
                return $message;
            }
        }

        foreach ($this->structured as $message) {
            if ($message !== '') {
                return $message;
            }
        }

        return 'The page content could not be saved.';
    }

    // Returns one structured field error message for the section form.
    public function structuredError(string $key): string
    {
        return trim((string) ($this->structured[$key] ?? ''));
    }

    // Builds an empty typed error bag for the CMS section form.
    public static function empty(): self
    {
        return new self();
    }
}