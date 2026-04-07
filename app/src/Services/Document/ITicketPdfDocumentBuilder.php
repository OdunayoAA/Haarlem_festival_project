<?php

namespace App\Services\Document;

use App\Models\Document\PdfTicketPage;

interface ITicketPdfDocumentBuilder
{
    /**
     * @param PdfTicketPage[] $pages
     */
    public function build(string $title, array $pages): string;
}
