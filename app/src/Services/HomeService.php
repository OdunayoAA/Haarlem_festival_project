<?php
namespace App\Services;

use App\Framework\Database;

final class HomeService implements IHomeService
{
    public static function createDefault(): self
    { return new self(); }

    public function treatmentsCount(): int
    { return (int)(($this->row()["c"] ?? 0)); }

    private function row(): array
    {
        $s = Database::pdo()->query("SELECT COUNT(*) c FROM treatments");
        return $s->fetch() ?: [];
    }
}
