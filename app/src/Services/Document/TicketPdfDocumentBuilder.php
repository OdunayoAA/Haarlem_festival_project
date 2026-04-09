<?php

namespace App\Services\Document;

use App\Exceptions\ConflictException;
use App\Models\Document\PdfTicketPage;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

final class TicketPdfDocumentBuilder implements ITicketPdfDocumentBuilder
{
    // Builds the ticket PDF with one QR ticket page per generated ticket. //
    public function buildTicketPdfDocument(string $title, array $pages): string
    {
        $this->requireFpdf();

        $pdf = new \FPDF('P', 'mm', 'A4');
        $pdf->SetAutoPageBreak(false);
        $pdf->SetTitle($title, true);

        if ($pages === []) {
            $this->addEmptyStatePage($pdf, $title);
            return $pdf->Output('S');
        }

        foreach ($pages as $page) {
            $this->addTicketPage($pdf, $page);
        }

        return $pdf->Output('S');
    }

    // Adds one empty-state ticket page when no ticket pages were generated. //
    private function addEmptyStatePage(\FPDF $pdf, string $title): void
    {
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 18);
        $pdf->SetXY(20, 18);
        $pdf->Cell(170, 10, $this->normalizePdfText($title), 0, 1);
        $pdf->SetFont('Arial', '', 12);
        $pdf->SetXY(20, 40);
        $pdf->MultiCell(170, 8, $this->normalizePdfText('No tickets were generated for this order.'), 0, 'L');
    }

    // Adds one ticket page with its QR code and readable details. //
    private function addTicketPage(\FPDF $pdf, PdfTicketPage $page): void
    {
        $pdf->AddPage();
        $pdf->SetFont('Arial', 'B', 18);
        $pdf->SetXY(20, 18);
        $pdf->Cell(170, 10, $this->normalizePdfText($page->title), 0, 1);
        $this->placeQrCodeImage($pdf, $page->ticketCode);

        $pdf->SetFont('Arial', '', 12);
        $pdf->SetXY(82, 36);

        foreach ($page->lines as $line) {
            $pdf->MultiCell(104, 7, $this->normalizePdfText($line), 0, 'L');
        }

        $pdf->Ln(4);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetX(82);
        $pdf->MultiCell(104, 7, $this->normalizePdfText('Ticket code: ' . $page->ticketCode), 0, 'L');
    }

    // Renders the QR code as a crisp PNG and places it on the page. //
    private function placeQrCodeImage(\FPDF $pdf, string $ticketCode): void
    {
        $path = $this->writeQrCodePng($ticketCode);

        try {
            $pdf->Image($path, 20, 34, 50, 50, 'PNG');
        } finally {
            @unlink($path);
        }
    }

    // Writes one QR code PNG to a temp file so FPDF can embed it reliably. //
    private function writeQrCodePng(string $ticketCode): string
    {
        $path = tempnam(sys_get_temp_dir(), 'ticket-qr-');
        if ($path === false) {
            throw new ConflictException('Ticket PDF generation failed because a temporary QR file could not be created.');
        }

        $qrCode = new QrCode(
            data: strtoupper(trim($ticketCode)),
            size: 320,
            margin: 12,
        );

        (new PngWriter())->write($qrCode)->saveToFile($path);
        return $path;
    }

    // Normalizes one printable ticket value into a PDF-safe ASCII string. //
    private function normalizePdfText(string $value): string
    {
        $trimmedValue = trim($value);
        $ascii = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $trimmedValue);
        $normalized = is_string($ascii) ? $ascii : $trimmedValue;
        return preg_replace('/[^\x20-\x7E]/', '?', $normalized) ?? '';
    }

    // Loads FPDF from the installed vendor path without noisy autoload warnings. //
    private function requireFpdf(): void
    {
        if (class_exists('FPDF', false)) {
            return;
        }

        $path = dirname(__DIR__, 3) . '/vendor/setasign/fpdf/fpdf.php';
        if (is_file($path)) {
            require_once $path;
        }

        if (class_exists('FPDF', false)) {
            return;
        }

        throw new ConflictException('Ticket PDF generation is not available because FPDF is not installed.');
    }
}