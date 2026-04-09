<?php

namespace App\Models\Admin\History;

use App\Models\Admin\Content\AdminUploadedFile;

final class HistoryTicketCardInput
{
    public function __construct(
        public readonly string $title,
        public readonly string $subtitle,
        public readonly string $priceLabel,
        public readonly string $price,
        public readonly string $perkOne,
        public readonly string $perkTwo,
        public readonly string $perkThree,
        public readonly string $imageUrl,
        public readonly AdminUploadedFile $imageUpload = new AdminUploadedFile(),
    ) {}
}
