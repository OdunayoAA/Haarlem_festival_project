<?php

namespace App\Services\Document;

use App\Models\Document\PdfTicketPage;
use App\Models\Document\QrCodeMatrix;

final class SimplePdfDocumentBuilder implements ISimplePdfDocumentBuilder
{
    // This method builds one simple multi-page PDF from a title and plain text lines.
    public function build(string $title, array $lines): string
    {
        return $this->document($this->pageStreams($title, $lines));
    }

    // This method builds one ticket PDF where each page contains one QR code and its ticket details.
    public function buildTicketPages(string $title, array $pages): string
    {
        if ($pages === []) {
            return $this->build($title, ['No content available.']);
        }

        return $this->document(array_map([$this, 'ticketPageStream'], $pages));
    }

    // This method splits the plain text content into printable PDF text streams.
    private function pageStreams(string $title, array $lines): array
    {
        $allLines = array_merge([$title, ''], array_map([$this, 'normalizeLine'], $lines));
        $pages = array_chunk($allLines, 38);
        return $pages === [] ? [$this->pageStream(['No content available.'])] : array_map([$this, 'pageStream'], $pages);
    }

    // This method builds one plain-text page stream for the shared document builder.
    private function pageStream(array $lines): string
    {
        return implode("\n", array_merge($this->textCommands($lines, 50, 790, 18), ['ET']));
    }

    // This method builds one ticket page stream with text on the left and the QR code on the right.
    private function ticketPageStream(PdfTicketPage $page): string
    {
        $commands = $this->textCommands(array_merge([$page->title, ''], $page->lines), 50, 790, 18);
        $commands[] = 'ET';
        $commands = array_merge($commands, $this->qrCommands($page->qrCode, 392, 760, 6));
        return implode("\n", $commands);
    }

    // This method builds the shared PDF text commands for one ordered set of lines.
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

    // This method converts one QR matrix into filled PDF rectangles on the ticket page.
    private function qrCommands(QrCodeMatrix $qrCode, int $startX, int $topY, int $moduleSize): array
    {
        $commands = ['0 g'];
        $quietZone = 4;
        $totalModules = $qrCode->size + ($quietZone * 2);

        foreach ($qrCode->modules as $rowIndex => $row) {
            foreach ($row as $columnIndex => $isDark) {
                if (!$isDark) {
                    continue;
                }

                $x = $startX + (($columnIndex + $quietZone) * $moduleSize);
                $y = $topY - (($rowIndex + $quietZone + 1) * $moduleSize);
                $commands[] = $x . ' ' . $y . ' ' . $moduleSize . ' ' . $moduleSize . ' re f';
            }
        }

        $captionY = $topY - ($totalModules * $moduleSize) - 18;
        $commands[] = 'BT';
        $commands[] = '/F1 10 Tf';
        $commands[] = $startX . ' ' . $captionY . ' Td';
        $commands[] = '(' . $this->escapeText($qrCode->value) . ') Tj';
        $commands[] = 'ET';
        return $commands;
    }

    // This method renders the final PDF document with a shared font and one stream per page.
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

    // This method builds the shared pages object that references every page object in order.
    private function pagesObject(array $pageStreams): string
    {
        $pageIds = [];

        foreach (array_keys($pageStreams) as $index) {
            $pageIds[] = (4 + ($index * 2)) . ' 0 R';
        }

        return '<< /Type /Pages /Kids [' . implode(' ', $pageIds) . '] /Count ' . count($pageIds) . ' >>';
    }

    // This method wraps one page stream into a PDF content object.
    private function contentObject(string $stream): string
    {
        return "<< /Length " . strlen($stream) . " >>\nstream\n" . $stream . "\nendstream";
    }

    // This method builds the final PDF bytes including the xref table and trailer.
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

    // This method normalizes one text line into a PDF-safe printable string.
    private function normalizeLine(string $value): string
    {
        $trimmed = trim($value);
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $trimmed);
        $normalized = is_string($ascii) ? $ascii : $trimmed;
        return preg_replace('/[^\x20-\x7E]/', '?', $normalized) ?? '';
    }

    // This method escapes one PDF text string so it can be embedded inside parentheses.
    private function escapeText(string $value): string
    {
        return str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $this->normalizeLine($value));
    }
}
