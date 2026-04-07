<?php

namespace App\Services\Document;

interface ITextPdfDocumentBuilder
{
    public function build(string $title, array $lines): string;
}
