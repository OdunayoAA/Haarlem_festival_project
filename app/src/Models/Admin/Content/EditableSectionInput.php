<?php

namespace App\Models\Admin\Content;

use App\Models\Database\Content\PageSection;

final class EditableSectionInput
{
    public function __construct(
        public readonly int $id,
        public readonly string $sectionType,
        public readonly int $sortOrder,
        public readonly string $title,
        public readonly string $content,
        public readonly string $imageUrl,
        public readonly string $buttonText,
        public readonly string $buttonUrl,
        public readonly string $subtitle,
        public readonly string $labelText,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}

    // Builds one typed editor row from the stored page section. //
    public static function fromSection(PageSection $section): self
    {
        return new self(
            id: (int) ($section->id ?? 0),
            sectionType: (string) ($section->section_type ?? ''),
            sortOrder: (int) ($section->sort_order ?? 0),
            title: trim((string) ($section->title ?? '')),
            content: trim((string) ($section->content ?? '')),
            imageUrl: trim((string) ($section->image_url ?? '')),
            buttonText: trim((string) ($section->button_text ?? '')),
            buttonUrl: trim((string) ($section->button_url ?? '')),
            subtitle: trim((string) ($section->subtitle ?? '')),
            labelText: trim((string) ($section->label_text ?? '')),
        );
    }

    // Builds one typed editor row from the submitted fixed-page form. //
    public static function fromRequest(array $request, AdminUploadedFile $imageUpload): self
    {
        return new self(
            id: isset($request['id']) && ctype_digit((string) $request['id']) ? (int) $request['id'] : 0,
            sectionType: trim((string) ($request['section_type'] ?? '')),
            sortOrder: isset($request['sort_order']) && is_numeric((string) $request['sort_order']) ? (int) $request['sort_order'] : 0,
            title: trim((string) ($request['title'] ?? '')),
            content: trim((string) ($request['content'] ?? '')),
            imageUrl: trim((string) ($request['image_url'] ?? '')),
            buttonText: trim((string) ($request['button_text'] ?? '')),
            buttonUrl: trim((string) ($request['button_url'] ?? '')),
            subtitle: trim((string) ($request['subtitle'] ?? '')),
            labelText: trim((string) ($request['label_text'] ?? '')),
            imageUpload: $imageUpload,
        );
    }
}
