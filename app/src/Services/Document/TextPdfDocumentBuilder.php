<?php

namespace App\Services\Document;

final class TextPdfDocumentBuilder implements ITextPdfDocumentBuilder
{
    // This method builds one simple multi-page PDF from a title and plain text lines. //
    public function buildTextPdfDocument(string $title, array $lines): string
    {
        return $this->buildPdfDocument($this->pageStreams($title, $lines));
    }

    // This method splits the plain text content into printable PDF text streams. //
    private function pageStreams(string $title, array $lines): array
    {
        $allLines = array_merge([$title, ''], array_map([$this, 'normalizeLine'], $lines));
        $pages = array_chunk($allLines, 38);
        return $pages === [] ? [$this->pageStream(['No content available.'])] : array_map([$this, 'pageStream'], $pages);
    }

    // This method builds one plain-text page stream for the shared document builder. //
    private function pageStream(array $lines): string
    {
        return implode("\n", array_merge($this->textCommands($lines, 50, 790, 18), ['ET']));
    }

    // This method builds the shared PDF text commands for one ordered set of lines. //
    private function textCommands(array $lines, int $startX, int $startY, int $lineHeight): array
    {
        $commands = ['BT', '/F1 12 Tf', $startX . ' ' . $startY . ' Td'];

        foreach (array_values($lines) as $index => $line) {
            if ($index > 0) {
                $commands[] = '0 -' . $lineHeight . ' Td';
            }

            $commands[] = '(' . $this->escapeText($line) . ') Tj';
        }

        return $commands;
    }


    // This method renders the final PDF document with a shared font and one stream per page. //
    private function buildPdfDocument(array $pageStreams): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => $this->buildPagesObject($pageStreams),
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        foreach (array_values($pageStreams) as $index => $pageStream) {
            $pageObjectId = 4 + ($index * 2);
            $contentObjectId = $pageObjectId + 1;
            $objects[$pageObjectId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents ' . $contentObjectId . ' 0 R >>';
            $objects[$contentObjectId] = $this->buildContentObject($pageStream);
        }

        ksort($objects);
        return $this->assemblePdfFromObjects($objects);
    }

    // This method builds the shared pages object that references every page object in order. //
    private function buildPagesObject(array $pageStreams): string
    {
        $pageIds = [];

        foreach (array_keys($pageStreams) as $index) {
            $pageIds[] = (4 + ($index * 2)) . ' 0 R';
        }

        return '<< /Type /Pages /Kids [' . implode(' ', $pageIds) . '] /Count ' . count($pageIds) . ' >>';
    }

    // This method wraps one page stream into a PDF content object. //
    private function buildContentObject(string $stream): string
    {
        return "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
    }

    // This method builds the final PDF bytes including the xref table and trailer. //
    private function assemblePdfFromObjects(array $objects): string
    {
        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $id => $body) {
            $offsets[$id] = strlen($pdf);
            $pdf .= $id . " 0 obj\n" . $body . "\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $pdf .= "xref\n";
        $pdf .= '0 ' . (count($objects) + 1) . "\n";
        $pdf .= "0000000000 65535 f \n";

        foreach (array_keys($objects) as $id) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$id]);
        }

        $pdf .= 'trailer << /Size ' . (count($objects) + 1) . ' /Root 1 0 R >>' . "\n";
        $pdf .= "startxref\n";
        $pdf .= $xrefOffset . "\n";
        $pdf .= '%%EOF';

        return $pdf;
    }

    // This method normalizes one text line into a PDF-safe printable string. //
    private function normalizeLine(string $value): string
    {
        $trimmed = trim($value);
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $trimmed);
        $normalized = is_string($ascii) ? $ascii : $trimmed;
        return preg_replace('/[^\x20-\x7E]/', '?', $normalized) ?? '';
    }

    // This method escapes one PDF text string so it can be embedded inside parentheses. //
    private function escapeText(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $this->normalizeLine($value));
    }
}

