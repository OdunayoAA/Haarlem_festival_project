<?php
namespace App\Framework;

use PDO;

abstract class BaseRepository
{
    protected function pdo(): PDO
    {
        return Database::pdo();
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        $s = $this->pdo()->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $s = $this->pdo()->prepare($sql);
        $s->execute($params);
        $row = $s->fetch();
        return $row ?: null;
    }

    protected function exec(string $sql, array $params = []): void
    {
        $this->pdo()->prepare($sql)->execute($params);
    }

    protected function insertId(string $sql, array $params = []): int
    {
        $this->exec($sql, $params);
        return (int)$this->pdo()->lastInsertId();
    }

    public function lastInsertId(): string
    {
        return $this->pdo()->lastInsertId();
    }
}