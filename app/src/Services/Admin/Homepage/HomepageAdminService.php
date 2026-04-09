<?php

namespace App\Services\Admin\Homepage;

use App\Exceptions\ConflictException;
use App\Exceptions\NotFoundException;
use App\Exceptions\ValidationException;
use App\Models\AdminContent\AdminUploadedFile;
use App\Models\AdminContent\EditablePageState;
use App\Models\AdminContent\EditableSectionInput;
use App\Models\PageSection;
use App\Repositories\Page\IPageRepository;
use App\Repositories\Page\PageRepository;
use App\Repositories\PageSection\IPageSectionRepository;
use App\Repositories\PageSection\PageSectionRepository;

final class HomepageAdminService implements IHomepageAdminService
{
    private const PAGE_CODE = 'fixed-home';

    public static function createDefault(): self
    {
        return new self(new PageRepository(), new PageSectionRepository());
    }

    public function __construct(
        private IPageRepository $pageRepository,
        private IPageSectionRepository $pageSectionRepository,
    ) {}

    // Get: Loads the homepage CMS state. //
    public function getPageState(): EditablePageState
    {
        $page = $this->page();
        return new EditablePageState($page, $this->sections((int) $page->id));
    }

    // Post: Updates the homepage CMS state. //
    public function updatePage(array $post, array $files): EditablePageState
    {
        $page = $this->page();
        $this->saveSections((int) $page->id, $post['sections'] ?? [], $files['sections'] ?? null);
        return $this->getPageState();
    }

    // Loads the fixed homepage page row. //
    private function page()
    {
        $page = $this->pageRepository->findStandaloneByDefinitionCode(self::PAGE_CODE);
        if ($page !== null) { return $page; }
        throw new NotFoundException('The selected page could not be found.');
    }

    // Loads the stored homepage section rows. //
    private function sections(int $pageId): array
    {
        return array_map(static fn(PageSection $item): EditableSectionInput => EditableSectionInput::fromSection($item), $this->pageSectionRepository->findByPageId($pageId));
    }

    // Saves the posted homepage section rows. //
    private function saveSections(int $pageId, mixed $sections, mixed $uploads): void
    {
        $stored = $this->pageSectionRepository->findByPageId($pageId);
        $posted = $this->postedSections($sections, $uploads);
        $this->sync($stored, $posted);
    }

    // Builds the posted homepage section rows. //
    private function postedSections(mixed $sections, mixed $uploads): array
    {
        if (!is_array($sections)) { throw new ValidationException('The submitted page content is invalid.'); }
        $items = [];
        foreach ($sections as $index => $section) {
            if (is_array($section)) { $items[] = EditableSectionInput::fromRequest($section, $this->upload($uploads, (string) $index)); }
        }
        return $items;
    }

    // Loads one nested uploaded file. //
    private function upload(mixed $uploads, string $index): AdminUploadedFile
    {
        if (!is_array($uploads)) { return new AdminUploadedFile(); }
        return new AdminUploadedFile((string) ($uploads['name'][$index]['image_file'] ?? ''), (string) ($uploads['type'][$index]['image_file'] ?? ''), (string) ($uploads['tmp_name'][$index]['image_file'] ?? ''), (int) ($uploads['error'][$index]['image_file'] ?? UPLOAD_ERR_NO_FILE), (int) ($uploads['size'][$index]['image_file'] ?? 0));
    }

    // Syncs the posted section rows onto the stored fixed rows. //
    private function sync(array $stored, array $posted): void
    {
        if (count($stored) !== count($posted)) { throw new ConflictException('The fixed section set changed. Please refresh and try again.'); }
        foreach ($stored as $index => $section) { $this->saveSection($section, $posted[$index]); }
    }

    // Saves one homepage section row. //
    private function saveSection(PageSection $section, EditableSectionInput $input): void
    {
        $this->guard($section, $input);
        $section->title = $this->nullable($input->title);
        $section->content = $this->nullable($input->content);
        $section->image_url = $this->image($input);
        $section->button_text = $this->nullable($input->buttonText);
        $section->button_url = $this->nullable($input->buttonUrl);
        $section->subtitle = $this->nullable($input->subtitle);
        $section->label_text = $this->nullable($input->labelText);
        $section->sort_order = $input->sortOrder;
        $this->pageSectionRepository->update($section);
    }

    // Guards the fixed homepage structure. //
    private function guard(PageSection $section, EditableSectionInput $input): void
    {
        if ((int) ($section->id ?? 0) === $input->id && $section->section_type === $input->sectionType) { return; }
        throw new ConflictException('The fixed section structure cannot be changed from the form.');
    }

    // Resolves the stored image value. //
    private function image(EditableSectionInput $input): ?string
    {
        return $input->imageUpload->isUploaded() ? $this->moveUpload($input->imageUpload) : $this->nullable($input->imageUrl);
    }

    // Stores one uploaded image. //
    private function moveUpload(AdminUploadedFile $file): string
    {
        $extension = strtolower(pathinfo($file->name, PATHINFO_EXTENSION));
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'svg'], true)) { throw new ValidationException('Only JPG, PNG, GIF, WEBP, and SVG uploads are allowed.'); }
        $directory = dirname(__DIR__, 4) . '/public/uploads';
        $target = 'cms-' . date('YmdHis') . '-' . bin2hex(random_bytes(6)) . '.' . $extension;
        if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) { throw new ValidationException('The uploads folder could not be created.'); }
        if (!move_uploaded_file($file->temporaryPath, $directory . '/' . $target)) { throw new ValidationException('The uploaded image could not be saved.'); }
        return '/uploads/' . $target;
    }

    // Converts one value into a nullable DB string. //
    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
