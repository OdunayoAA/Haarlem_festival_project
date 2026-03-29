<?php

namespace App\Mappers\Page;

use App\Enum\SectionType;
use App\Models\Page;
use App\Models\PageSection;

final class PageAssetPathMapper
{
    // This normalizes one page section image path based on the live page event type.
    public function normalizeSectionMedia(Page $page, PageSection $section, SectionType $sectionType): void
    {
        if ($this->isJazzEventType($page->eventType)) {
            $this->normalizeJazzSectionMedia($section, $sectionType);
        }

        if ($this->isYummyEventType($page->eventType)) {
            $this->normalizeYummySectionMedia($section, $sectionType);
        }
    }

    // This resolves one event hero image path using the correct legacy or upload prefix.
    public function normalizeHeroPath(string $path, ?string $eventType): string
    {
        if ($this->isJazzEventType($eventType)) {
            return $this->resolveLegacyAssetPath(
                $path,
                '/assets/jazz/events',
                '/assets/jazz/events/default-hero.png'
            );
        }

        return $this->normalizeStoredImagePath($path);
    }

    // This normalizes one event gallery image list using the correct public path strategy.
    public function normalizeGalleryImages(array $images, ?string $eventType): array
    {
        if ($this->isJazzEventType($eventType)) {
            return array_map(
                fn($image) => (object) [
                    'id' => $image->id ?? null,
                    'eventId' => $image->eventId ?? null,
                    'imageType' => $image->imageType ?? null,
                    'altText' => $image->altText ?? null,
                    'sortOrder' => $image->sortOrder ?? 0,
                    'fileName' => $this->resolveLegacyAssetPath(
                        $image->fileName ?? '',
                        '/assets/jazz/events/gallery'
                    ),
                ],
                $images
            );
        }

        if ($this->isYummyEventType($eventType)) {
            return array_map(
                fn($image) => (object) [
                    'id' => $image->id ?? null,
                    'eventId' => $image->eventId ?? null,
                    'imageType' => $image->imageType ?? null,
                    'altText' => $image->altText ?? null,
                    'sortOrder' => $image->sortOrder ?? 0,
                    'fileName' => $this->normalizeStoredImagePath($image->fileName ?? ''),
                ],
                $images
            );
        }

        return $images;
    }

    // This normalizes one shared upload image path into the public upload URL.
    public function normalizeStoredImagePath(?string $path): string
    {
        $value = trim((string) $path);

        if ($value === '') {
            return '';
        }

        if ($this->isRenderablePath($value)) {
            return $value;
        }

        return '/uploads/' . ltrim($value, '/');
    }

    // This resolves one legacy asset path while preserving already renderable public paths.
    public function resolveLegacyAssetPath(?string $path, string $legacyPrefix, ?string $fallback = null): string
    {
        $value = trim((string) $path);

        if ($value === '') {
            $value = trim((string) $fallback);
        }

        if ($value === '') {
            return '';
        }

        if ($this->isRenderablePath($value)) {
            return $value;
        }

        return rtrim($legacyPrefix, '/') . '/' . ltrim($value, '/');
    }

    // This resolves one festival pass image path using the event-type-specific public folder.
    public function resolveFestivalPassImagePath(string $path, ?string $eventType): string
    {
        if ($path === '') {
            return '';
        }

        if ($this->isRenderablePath($path)) {
            return $path;
        }

        return match (strtolower((string) $eventType)) {
            'jazz' => '/assets/jazz/passes/' . ltrim($path, '/'),
            'dance' => '/assets/dance/passes/' . ltrim($path, '/'),
            default => '/uploads/' . ltrim($path, '/'),
        };
    }

    // This resolves one stored History media value into a public asset path.
    public function resolveHistoryMediaPath(string $path): string
    {
        return $this->resolveLegacyAssetPath($path, '/assets/history');
    }

    // This finds the first image object in one list that matches the requested image type.
    public function firstImageOfType(array $images, string $type): ?object
    {
        foreach ($images as $image) {
            if (($image->imageType ?? null) === $type) {
                return $image;
            }
        }

        return null;
    }

    // This tells the page mapper whether one event type should use Jazz legacy media rules.
    public function isJazzEventType(?string $eventType): bool
    {
        return $eventType !== null && strcasecmp($eventType, 'jazz') === 0;
    }

    // This tells the page mapper whether one event type should use Yummy media rules.
    public function isYummyEventType(?string $eventType): bool
    {
        return $eventType !== null && strcasecmp($eventType, 'yummy') === 0;
    }

    // This tells the page mapper whether one image path can already be rendered by the browser.
    public function isRenderablePath(string $path): bool
    {
        return str_starts_with($path, '/')
            || str_starts_with($path, 'http://')
            || str_starts_with($path, 'https://')
            || str_starts_with($path, '//')
            || str_starts_with($path, 'data:');
    }

    // This normalizes one Jazz page section media path using the legacy Jazz asset folders.
    private function normalizeJazzSectionMedia(PageSection $section, SectionType $sectionType): void
    {
        $section->imageUrl = match ($sectionType) {
            SectionType::HeroBanner,
            SectionType::Hero => $this->resolveLegacyAssetPath(
                $section->imageUrl ?? '',
                '/assets/jazz',
                '/assets/jazz/header_image.png'
            ),
            SectionType::AboutSection,
            SectionType::About => $this->resolveLegacyAssetPath(
                $section->imageUrl ?? '',
                '/assets/jazz',
                '/assets/jazz/jazz_about.png'
            ),
            default => $section->imageUrl,
        };
    }

    // This normalizes one Yummy page section media path using the legacy Yummy asset folder.
    private function normalizeYummySectionMedia(PageSection $section, SectionType $sectionType): void
    {
        $section->imageUrl = match ($sectionType) {
            SectionType::HeroBanner,
            SectionType::HowItWorks,
            SectionType::Chef => $this->resolveLegacyAssetPath(
                $section->imageUrl ?? '',
                '/assets/yummy'
            ),
            default => $section->imageUrl,
        };
    }
}
