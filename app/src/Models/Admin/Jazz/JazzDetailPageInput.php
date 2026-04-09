<?php

namespace App\Models\Admin\Jazz;

use App\Models\Admin\Content\AdminUploadedFile;

final class JazzDetailPageInput
{
    public function __construct(
        public readonly string $heroTitle,
        public readonly string $heroBody,
        public readonly string $heroButtonText,
        public readonly string $metaBody,
        public readonly string $metaButtonText,
        public readonly string $metaButtonUrl,
        public readonly string $startsLabel,
        public readonly string $endsLabel,
        public readonly string $priceLabel,
        public readonly string $locationLabel,
        public readonly string $descriptionTitle,
        public readonly string $descriptionBody,
        public readonly string $albumsTitle,
        public readonly string $albumsBody,
        public readonly string $albumOneTitle,
        public readonly string $albumOneReleaseDate,
        public readonly string $albumOneDescription,
        public readonly string $albumOneListenUrl,
        public readonly string $albumOneButtonText,
        public readonly string $albumOneCoverImage,
        public readonly string $albumTwoTitle,
        public readonly string $albumTwoReleaseDate,
        public readonly string $albumTwoDescription,
        public readonly string $albumTwoListenUrl,
        public readonly string $albumTwoButtonText,
        public readonly string $albumTwoCoverImage,
        public readonly string $albumThreeTitle,
        public readonly string $albumThreeReleaseDate,
        public readonly string $albumThreeDescription,
        public readonly string $albumThreeListenUrl,
        public readonly string $albumThreeButtonText,
        public readonly string $albumThreeCoverImage,
        public readonly string $galleryTitle,
        public readonly string $galleryEmptyText,
        public readonly AdminUploadedFile $albumOneCoverUpload = new AdminUploadedFile(),
        public readonly AdminUploadedFile $albumTwoCoverUpload = new AdminUploadedFile(),
        public readonly AdminUploadedFile $albumThreeCoverUpload = new AdminUploadedFile(),
    ) {}
}
