<?php

namespace App\Services\Document;

use App\Models\Document\QrCodeMatrix;
use RuntimeException;

final class TicketQrCodeBuilder implements ITicketQrCodeBuilder
{
    private const MATRIX_SIZE = 21;
    private const DATA_CODEWORD_COUNT = 19;
    private const ECC_CODEWORD_COUNT = 7;
    private const MASK_PATTERN = 0;
    private const QUIET_ZONE = 4;
    private const ALPHANUMERIC_CHARSET = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ $%*+-./:';
    private const FORMAT_BITS = [
        0 => '111011111000100',
        1 => '111001011110011',
        2 => '111110110101010',
        3 => '111100010011101',
        4 => '110011000101111',
        5 => '110001100011000',
        6 => '110110001000001',
        7 => '110100101110110',
    ];

    // This method builds one ticket QR code using a version-1 alphanumeric QR layout.
    public function build(string $value): QrCodeMatrix
    {
        $normalizedValue = $this->normalizeValue($value);
        $dataCodewords = $this->dataCodewords($normalizedValue);
        $matrix = $this->emptyMatrix();
        $reserved = $this->emptyReserved();
        $this->addFixedPatterns($matrix, $reserved);
        $this->placeDataModules($matrix, $reserved, $this->bytesToBits(array_merge($dataCodewords, $this->errorCorrectionCodewords($dataCodewords))));
        $this->placeFormatInformation($matrix, $reserved);
        return new QrCodeMatrix($normalizedValue, self::MATRIX_SIZE, $this->finalizedMatrix($matrix));
    }

    // This method renders one QR code as inline SVG for the public ticket page.
    public function svg(QrCodeMatrix $qrCode, int $moduleSize = 8): string
    {
        $viewBoxSize = $qrCode->size + (self::QUIET_ZONE * 2);
        $pixelSize = $viewBoxSize * $moduleSize;
        $rectangles = [$this->svgRect(0, 0, $viewBoxSize, '#FFFFFF')];

        foreach ($qrCode->modules as $rowIndex => $row) {
            foreach ($row as $columnIndex => $isDark) {
                if (!$isDark) {
                    continue;
                }

                $rectangles[] = $this->svgRect($columnIndex + self::QUIET_ZONE, $rowIndex + self::QUIET_ZONE, 1, '#000000');
            }
        }

        return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ' . $viewBoxSize . ' ' . $viewBoxSize . '" width="' . $pixelSize . '" height="' . $pixelSize . '" aria-label="QR code for ticket ' . htmlspecialchars($qrCode->value, ENT_QUOTES, 'UTF-8') . '">' . implode('', $rectangles) . '</svg>';
    }

    // This method validates and normalizes one ticket code for the QR encoder.
    private function normalizeValue(string $value): string
    {
        $normalizedValue = strtoupper(trim($value));

        if ($normalizedValue === '') {
            throw new RuntimeException('QR code value is required.');
        }

        if (strlen($normalizedValue) > 25) {
            throw new RuntimeException('QR code value is too long.');
        }

        foreach (str_split($normalizedValue) as $character) {
            if (strpos(self::ALPHANUMERIC_CHARSET, $character) === false) {
                throw new RuntimeException('QR code value contains unsupported characters.');
            }
        }

        return $normalizedValue;
    }

    // This method prepares the reserved finder, separator, timing, and dark modules.
    private function addFixedPatterns(array &$matrix, array &$reserved): void
    {
        $this->addFinderPattern($matrix, $reserved, 0, 0);
        $this->addFinderPattern($matrix, $reserved, 0, self::MATRIX_SIZE - 7);
        $this->addFinderPattern($matrix, $reserved, self::MATRIX_SIZE - 7, 0);
        $this->addTimingPatterns($matrix, $reserved);
        $this->reserveFormatModules($reserved);
        $this->setModule($matrix, $reserved, self::MATRIX_SIZE - 8, 8, true);
    }

    // This method draws one finder pattern including its white separator border.
    private function addFinderPattern(array &$matrix, array &$reserved, int $rowStart, int $columnStart): void
    {
        for ($row = $rowStart - 1; $row <= $rowStart + 7; $row++) {
            for ($column = $columnStart - 1; $column <= $columnStart + 7; $column++) {
                if (!$this->inBounds($row, $column)) {
                    continue;
                }

                $relativeRow = $row - $rowStart;
                $relativeColumn = $column - $columnStart;
                $isSeparator = $relativeRow === -1 || $relativeRow === 7 || $relativeColumn === -1 || $relativeColumn === 7;
                $isDark = !$isSeparator && $this->finderModuleIsDark($relativeRow, $relativeColumn);
                $this->setModule($matrix, $reserved, $row, $column, $isDark);
            }
        }
    }

    // This method tells the finder-pattern writer which modules should be dark.
    private function finderModuleIsDark(int $relativeRow, int $relativeColumn): bool
    {
        if ($relativeRow === 0 || $relativeRow === 6 || $relativeColumn === 0 || $relativeColumn === 6) {
            return true;
        }

        if ($relativeRow === 1 || $relativeRow === 5 || $relativeColumn === 1 || $relativeColumn === 5) {
            return false;
        }

        return true;
    }

    // This method draws the shared timing patterns between the finder blocks.
    private function addTimingPatterns(array &$matrix, array &$reserved): void
    {
        for ($index = 8; $index < self::MATRIX_SIZE - 8; $index++) {
            $isDark = $index % 2 === 0;
            $this->setModule($matrix, $reserved, 6, $index, $isDark);
            $this->setModule($matrix, $reserved, $index, 6, $isDark);
        }
    }

    // This method reserves the format-information cells so data bits never overwrite them.
    private function reserveFormatModules(array &$reserved): void
    {
        foreach ($this->formatCoordinateCopies() as $coordinates) {
            foreach ($coordinates as $coordinate) {
                $reserved[$coordinate[0]][$coordinate[1]] = true;
            }
        }
    }

    // This method encodes the ticket code into QR alphanumeric data codewords.
    private function dataCodewords(string $value): array
    {
        $bits = '0010' . str_pad(decbin(strlen($value)), 9, '0', STR_PAD_LEFT);
        $characters = str_split($value);

        for ($index = 0; $index < count($characters); $index += 2) {
            $leftValue = $this->alphanumericValue($characters[$index]);
            $rightCharacter = $characters[$index + 1] ?? null;

            if ($rightCharacter === null) {
                $bits .= str_pad(decbin($leftValue), 6, '0', STR_PAD_LEFT);
                continue;
            }

            $pairValue = ($leftValue * 45) + $this->alphanumericValue($rightCharacter);
            $bits .= str_pad(decbin($pairValue), 11, '0', STR_PAD_LEFT);
        }

        $bits = $this->terminatedBits($bits);
        $codewords = $this->bitsToBytes($bits);

        while (count($codewords) < self::DATA_CODEWORD_COUNT) {
            $codewords[] = count($codewords) % 2 === 0 ? 0xEC : 0x11;
        }

        return $codewords;
    }

    // This method closes the data bit stream with the required QR terminator and byte padding.
    private function terminatedBits(string $bits): string
    {
        $capacity = self::DATA_CODEWORD_COUNT * 8;
        $terminatedBits = substr($bits . '0000', 0, $capacity);
        $paddingLength = (8 - (strlen($terminatedBits) % 8)) % 8;
        return $terminatedBits . str_repeat('0', $paddingLength);
    }

    // This method builds the Reed-Solomon error-correction codewords for the QR payload.
    private function errorCorrectionCodewords(array $dataCodewords): array
    {
        $remainder = array_fill(0, self::ECC_CODEWORD_COUNT, 0);
        $generator = [87, 229, 146, 149, 238, 102, 21];

        foreach ($dataCodewords as $codeword) {
            $factor = $codeword ^ $remainder[0];
            array_shift($remainder);
            $remainder[] = 0;

            foreach ($generator as $index => $coefficient) {
                $remainder[$index] ^= $this->gfMultiply($coefficient, $factor);
            }
        }

        return $remainder;
    }

    // This method multiplies two QR finite-field values using the QR reduction polynomial.
    private function gfMultiply(int $left, int $right): int
    {
        $result = 0;
        $multiplicand = $left;
        $multiplier = $right;

        while ($multiplier > 0) {
            if (($multiplier & 1) === 1) {
                $result ^= $multiplicand;
            }

            $multiplicand <<= 1;

            if (($multiplicand & 0x100) !== 0) {
                $multiplicand ^= 0x11D;
            }

            $multiplier >>= 1;
        }

        return $result;
    }

    // This method places the masked data bits into the remaining free QR cells.
    private function placeDataModules(array &$matrix, array &$reserved, array $bits): void
    {
        $bitIndex = 0;
        $movesUp = true;

        for ($column = self::MATRIX_SIZE - 1; $column > 0; $column -= 2) {
            if ($column === 6) {
                $column--;
            }

            $rows = $movesUp ? range(self::MATRIX_SIZE - 1, 0) : range(0, self::MATRIX_SIZE - 1);

            foreach ($rows as $row) {
                foreach ([$column, $column - 1] as $currentColumn) {
                    if ($reserved[$row][$currentColumn]) {
                        continue;
                    }

                    $bit = $bits[$bitIndex] ?? 0;
                    $matrix[$row][$currentColumn] = $this->maskedBit($row, $currentColumn, $bit);
                    $reserved[$row][$currentColumn] = true;
                    $bitIndex++;
                }
            }

            $movesUp = !$movesUp;
        }
    }

    // This method writes the fixed format-information bits for the selected mask pattern.
    private function placeFormatInformation(array &$matrix, array &$reserved): void
    {
        $bits = array_map(static fn(string $bit): bool => $bit === '1', str_split(self::FORMAT_BITS[self::MASK_PATTERN]));

        foreach ($this->formatCoordinateCopies() as $coordinates) {
            foreach ($coordinates as $index => $coordinate) {
                $this->setModule($matrix, $reserved, $coordinate[0], $coordinate[1], $bits[$index]);
            }
        }
    }

    // This method returns both QR format-information coordinate copies.
    private function formatCoordinateCopies(): array
    {
        return [
            [[8, 0], [8, 1], [8, 2], [8, 3], [8, 4], [8, 5], [8, 7], [8, 8], [7, 8], [5, 8], [4, 8], [3, 8], [2, 8], [1, 8], [0, 8]],
            [[20, 8], [19, 8], [18, 8], [17, 8], [16, 8], [15, 8], [14, 8], [13, 8], [8, 14], [8, 15], [8, 16], [8, 17], [8, 18], [8, 19], [8, 20]],
        ];
    }

    // This method returns whether the masked QR module should be dark.
    private function maskedBit(int $row, int $column, int $bit): bool
    {
        $maskBit = (($row + $column) % 2) === 0 ? 1 : 0;
        return ($bit ^ $maskBit) === 1;
    }

    // This method converts a QR bit string into an array of byte values.
    private function bitsToBytes(string $bits): array
    {
        $bytes = [];

        foreach (str_split($bits, 8) as $chunk) {
            $bytes[] = bindec($chunk);
        }

        return $bytes;
    }

    // This method converts the final QR codewords into bit values for matrix placement.
    private function bytesToBits(array $bytes): array
    {
        $bits = [];

        foreach ($bytes as $byte) {
            foreach (str_split(str_pad(decbin($byte), 8, '0', STR_PAD_LEFT)) as $bit) {
                $bits[] = (int) $bit;
            }
        }

        return $bits;
    }

    // This method resolves the alphanumeric table index for one supported QR character.
    private function alphanumericValue(string $character): int
    {
        return (int) strpos(self::ALPHANUMERIC_CHARSET, $character);
    }

    // This method writes one reserved QR module value into the matrix.
    private function setModule(array &$matrix, array &$reserved, int $row, int $column, bool $isDark): void
    {
        $matrix[$row][$column] = $isDark;
        $reserved[$row][$column] = true;
    }

    // This method returns whether one QR coordinate is inside the fixed matrix bounds.
    private function inBounds(int $row, int $column): bool
    {
        return $row >= 0 && $row < self::MATRIX_SIZE && $column >= 0 && $column < self::MATRIX_SIZE;
    }

    // This method returns a blank QR matrix filled with null modules before placement.
    private function emptyMatrix(): array
    {
        return array_fill(0, self::MATRIX_SIZE, array_fill(0, self::MATRIX_SIZE, null));
    }

    // This method returns a blank reserved-cell map for the QR writer.
    private function emptyReserved(): array
    {
        return array_fill(0, self::MATRIX_SIZE, array_fill(0, self::MATRIX_SIZE, false));
    }

    // This method normalizes all remaining empty cells into white QR modules.
    private function finalizedMatrix(array $matrix): array
    {
        return array_map(
            static fn(array $row): array => array_map(static fn(?bool $module): bool => $module === true, $row),
            $matrix,
        );
    }

    // This method renders one SVG rectangle for the QR output.
    private function svgRect(int $x, int $y, int $size, string $fill): string
    {
        return '<rect x="' . $x . '" y="' . $y . '" width="' . $size . '" height="' . $size . '" fill="' . $fill . '"/>';
    }
}
