<?php

namespace App\Framework;

use PDO;

abstract class BaseRepository
{
    protected function pdo(): PDO
    {
        return Database::pdo();
    }

    protected function fetch(string $sql, array $params = []): ?array
    {
        $s = $this->pdo()->prepare($sql);
        $s->execute($params);
        $row = $s->fetch();
        return $row ?: null;
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        $s = $this->pdo()->prepare($sql);
        $s->execute($params);
        return $s->fetchAll();
    }

    protected function exec(string $sql, array $params = []): bool
    {
        return $this->pdo()->prepare($sql)->execute($params);
    }

    protected function insertId(): int
    {
        return (int)$this->pdo()->lastInsertId();
    }

    protected function buildPlaceholders(array $values): string
    {
        return implode(',', array_fill(0, count($values), '?'));
    }
}
