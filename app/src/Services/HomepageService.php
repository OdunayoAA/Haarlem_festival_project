<?php

namespace App\Services;

use App\Models\Page;
use App\Models\PageSection;
use App\Repositories\HomepageRepository;
use App\Repositories\IHomepageRepository;

final class HomepageService implements IHomepageService
{
    // Create the default HomepageService instance with the concrete HomepageRepository dependency.
    public static function createDefault(): self
    {
        return new self(new HomepageRepository());
    }

    // Initialize the service with the homepage repository used for read and write operations.
    public function __construct(private IHomepageRepository $homepageRepository) {}

    // Load homepage page metadata with safe error handling.
    public function getPage(): Page
    {
        try {
            $page = $this->homepageRepository->findHomepagePage();
            if ($page === null || $page->id === null || $page->id <= 0) {
                throw new \Exception('Homepage not found');
            }

            return $page;
        } catch (\Exception $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load homepage');
        }
    }

    /** @return PageSection[] */
    // Load homepage section rows with safe error handling.
    public function getSections(): array
    {
        try {
            $page = $this->getPage();
            return $this->homepageRepository->findHomepageSections((int)$page->id);
        } catch (\Exception $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            error_log((string)$exception);
            throw new \Exception('Failed to load homepage sections');
        }
    }
}
