<?php

namespace App\Services\Cms\SectionForm;

use App\Models\Cms\CmsSectionFormInput;
use App\Models\Cms\CmsSectionSchema;
use App\Services\Cms\Text\CmsTextSanitizer;

final class CmsSectionContentMapper
{
    // Builds the stored section content payload from the typed generic section input.
    public function buildStoredContent(CmsSectionSchema $schema, CmsSectionFormInput $input, ?string $existingContent): ?string
    {
        if ($schema->fields === [] && $schema->imageFields === []) {
            $content = $schema->contentUsesTextEditor ? CmsTextSanitizer::sanitize($input->content) : $input->content;

            return $this->nullable($content);
        }

        $payload = $schema->replaceStructuredPayload
            ? []
            : $this->decodeJsonObject($existingContent);

        foreach ($schema->fields as $field) {
            $value = $input->structuredValue($field->key);
            $payload[$field->key] = $field->usesTextEditor() ? CmsTextSanitizer::sanitize($value) : $value;
        }

        foreach ($schema->imageFields as $field) {
            $payload[$field->key] = $input->structuredImagePath($field->key);
        }

        if ($schema->preserveRawContent) {
            $payload['body'] = $schema->contentUsesTextEditor
                ? CmsTextSanitizer::sanitize($input->content)
                : $input->content;
        }

        $payload = $this->pruneEmptyValues($payload);

        return $payload === [] ? null : json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }

    /** @return array<string, mixed> */
    // Decodes one stored JSON object used by a structured page section.
    public function decodeJsonObject(?string $value): array
    {
        $trimmed = trim((string) $value);
        if ($trimmed === '' || !str_starts_with($trimmed, '{')) {
            return [];
        }

        $decoded = json_decode($trimmed, true);

        return is_array($decoded) ? $decoded : [];
    }

    // Converts one empty section string into the nullable DB value the shared tables expect.
    public function nullable(string $value): ?string
    {
        $trimmed = trim($value);

        return $trimmed !== '' ? $trimmed : null;
    }

    // Removes empty values from one stored structured section payload.
    private function pruneEmptyValues(array $payload): array
    {
        foreach ($payload as $key => $value) {
            if (is_array($value)) {
                $payload[$key] = $this->pruneEmptyValues($value);
                if ($payload[$key] === []) {
                    unset($payload[$key]);
                }
                continue;
            }

            if ($value === null || trim((string) $value) === '') {
                unset($payload[$key]);
            }
        }

        return $payload;
    }
}