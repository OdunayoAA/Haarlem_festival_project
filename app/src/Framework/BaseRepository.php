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
        $statement = $this->pdo()->prepare($sql);
        $statement->execute($params);
        $databaseRow = $statement->fetch();
        return $databaseRow ?: null;
    }

    protected function fetchAll(string $sql, array $params = []): array
    {
        $statement = $this->pdo()->prepare($sql);
        $statement->execute($params);
        return $statement->fetchAll();
    }

    protected function exec(string $sql, array $params = []): bool
    {
        return $this->pdo()->prepare($sql)->execute($params);
    }

    protected function insertId(): int
    {
        return (int) $this->pdo()->lastInsertId();
    }

    protected function buildPlaceholders(array $values): string
    {
        return implode(',', array_fill(0, count($values), '?'));
    }
}
