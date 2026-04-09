<?php

namespace App\Services\Document;

interface ITextPdfDocumentBuilder
{
    public function buildTextPdfDocument(string $title, array $lines): string;
}

