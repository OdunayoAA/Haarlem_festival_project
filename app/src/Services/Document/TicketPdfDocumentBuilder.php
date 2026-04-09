<?php

namespace App\Services\Document;

use App\Exceptions\ConflictException;
use App\Models\Document\PdfTicketPage;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PdfWriter;

final class TicketPdfDocumentBuilder implements ITicketPdfDocumentBuilder
{
    private const QR_X = 20;
    private const QR_Y = 34;
    private const QR_SIZE = 50;
    private const TEXT_X = 82;
    private const TEXT_WIDTH = 104;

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

        (new PdfWriter())->write(
            new QrCode(
                data: strtoupper(trim($page->ticketCode)),
                size: self::QR_SIZE,
                margin: 0,
            ),
            null,
            null,
            [
                PdfWriter::WRITER_OPTION_PDF => $pdf,
                PdfWriter::WRITER_OPTION_X => self::QR_X,
                PdfWriter::WRITER_OPTION_Y => self::QR_Y,
            ],
        );

        $pdf->SetFont('Arial', '', 12);
        $this->writeTicketLines($pdf, $page->lines);

        $pdf->Ln(4);
        $pdf->SetFont('Arial', 'B', 12);
        $pdf->SetX(self::TEXT_X);
        $pdf->MultiCell(self::TEXT_WIDTH, 7, $this->normalizePdfText('Ticket code: ' . $page->ticketCode), 0, 'L');
    }

    // Writes the readable ticket lines without letting MultiCell drift under the QR code. //
    private function writeTicketLines(\FPDF $pdf, array $lines): void
    {
        $pdf->SetXY(self::TEXT_X, 36);

        foreach ($lines as $line) {
            $pdf->SetX(self::TEXT_X);
            $pdf->MultiCell(self::TEXT_WIDTH, 7, $this->normalizePdfText($line), 0, 'L');
        }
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