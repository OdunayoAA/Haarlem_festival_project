<?php

namespace App\Services\Document;

use App\Models\Document\PdfTicketPage;

interface ISimplePdfDocumentBuilder
{
    public function build(string $title, array $lines): string;

    /**
     * @param PdfTicketPage[] $pages
     */
    public function buildTicketPages(string $title, array $pages): string;
}