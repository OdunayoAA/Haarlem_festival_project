<?php

namespace App\Models\Cms;

final class CmsPageFormErrors
{
    public function __construct(
        public readonly string $form = '',
        public readonly string $pageType = '',
        public readonly string $pageDefinitionId = '',
        public readonly string $eventId = '',
    ) {}

    // Tells the controller whether the CMS form has any validation problems to show.
    public function hasAny(): bool
    {
        return $this->form !== ''
            || $this->pageType !== ''
            || $this->pageDefinitionId !== ''
            || $this->eventId !== '';
    }

    // Returns the first validation message that should be shown as a generic failure.
    public function firstMessage(): string
    {
        foreach ([$this->form, $this->pageType, $this->pageDefinitionId, $this->eventId] as $message) {
            if ($message !== '') {
                return $message;
            }
        }

        return 'The page could not be saved.';
    }

    // Builds an empty typed error bag for the CMS page form.
    public static function empty(): self
    {
        return new self();
    }
}
