<?php

namespace App\Services\Document;

final class SimplePdfDocumentBuilder
{
    /**
     * Builds one simple multi-page PDF from a title and plain text lines.
     * Uses no mapper dependencies.
     *
     * @param string[] $lines
     */
    public function build(string $title, array $lines): string
    {
        return $this->document($this->pageStreams($title, $lines));
    }

    /**
     * Splits the document content into printable PDF text streams.
     * Uses no mapper dependencies.
     *
     * @param string[] $lines
     * @return string[]
     */
    private function pageStreams(string $title, array $lines): array
    {
        $allLines = array_merge([$title, ''], array_map([$this, 'normalizeLine'], $lines));
        $pages = array_chunk($allLines, 38);
        return $pages === [] ? [$this->pageStream(['No content available.'])] : array_map([$this, 'pageStream'], $pages);
    }

    /**
     * Builds one page text stream for the PDF body.
     * Uses no mapper dependencies.
     *
     * @param string[] $lines
     */
    private function pageStream(array $lines): string
    {
        $commands = ['BT', '/F1 12 Tf', '50 790 Td'];

        foreach (array_values($lines) as $index => $line) {
            if ($index > 0) {
                $commands[] = '0 -18 Td';
            }

            $commands[] = '(' . $this->escapeText($line) . ') Tj';
        }

        $commands[] = 'ET';
        return implode("\n", $commands);
    }

    /**
     * Renders the final PDF document with a shared font and one stream per page.
     * Uses no mapper dependencies.
     *
     * @param string[] $pageStreams
     */
    private function document(array $pageStreams): string
    {
        $objects = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            2 => $this->pagesObject($pageStreams),
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>',
        ];

        foreach (array_values($pageStreams) as $index => $pageStream) {
            $pageObjectId = 4 + ($index * 2);
            $contentObjectId = $pageObjectId + 1;
            $objects[$pageObjectId] = '<< /Type /Page /Parent 2 0 R /MediaBox [0 0 595 842] /Resources << /Font << /F1 3 0 R >> >> /Contents ' . $contentObjectId . ' 0 R >>';
            $objects[$contentObjectId] = $this->contentObject($pageStream);
        }

        ksort($objects);
        return $this->pdfFromObjects($objects);
    }

    /**
     * Builds the shared pages object that references every page object in order.
     * Uses no mapper dependencies.
     *
     * @param string[] $pageStreams
     */
    private function pagesObject(array $pageStreams): string
    {
        $pageIds = [];

        foreach (array_keys($pageStreams) as $index) {
            $pageIds[] = (4 + ($index * 2)) . ' 0 R';
        }

        return '<< /Type /Pages /Kids [' . implode(' ', $pageIds) . '] /Count ' . count($pageIds) . ' >>';
    }

    /**
     * Wraps one plain text page stream into a PDF content object.
     * Uses no mapper dependencies.
     */
    private function contentObject(string $stream): string
    {
        return "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
    }

    /**
     * Builds the final PDF bytes including the xref table and trailer.
     * Uses no mapper dependencies.
     *
     * @param array<int, string> $objects
     */
    private function pdfFromObjects(array $objects): string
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

    /**
     * Normalizes one text line into a PDF-safe printable string.
     * Uses no mapper dependencies.
     */
    private function normalizeLine(string $value): string
    {
        $trimmed = trim($value);
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $trimmed);
        $normalized = is_string($ascii) ? $ascii : $trimmed;
        return preg_replace('/[^\x20-\x7E]/', '?', $normalized) ?? '';
    }

    /**
     * Escapes one PDF text string so it can be embedded inside parentheses.
     * Uses no mapper dependencies.
     */
    private function escapeText(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\(', '\)'], $this->normalizeLine($value));
    }
}
