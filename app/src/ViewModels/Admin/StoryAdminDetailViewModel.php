<?php

namespace App\ViewModels\Admin;

final class StoryAdminDetailViewModel
{
    // Build typed Story admin detail editor view data.
    public function __construct(
        public string $title,
        public string $css,
        public string $csrf,
        public int $eventId,
        public string $detailTitle,
        public string $detailParagraphOne,
        public string $detailParagraphTwo,
        public string $detailParagraphThree,
        public string $detailImageUrl,
        public string $detailInfoLeftTitle,
        public string $detailInfoLeftBody,
        public string $detailInfoLeftNote,
        public string $detailInfoRightTitle,
        public string $detailInfoRightBody,
        public string $detailGalleryTitle,
    ) {}
}
