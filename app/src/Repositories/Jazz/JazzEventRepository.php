<?php
namespace App\Repositories\Jazz;

use PDO;

final class JazzEventRepository
{
    public function __construct(private PDO $db) {}

    public function findAllJazzEvents(): array
    {
        $sql = "
            SELECT e.*
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE et.name = 'Jazz'
            ORDER BY e.created_at DESC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function findBySlug(string $slug): ?array
    {
        $sql = "
            SELECT e.*
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE et.name = 'Jazz' AND e.slug = :slug
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findById(int $id): ?array
{
    $sql = "
        SELECT e.*
        FROM events e
        JOIN event_types et ON et.id = e.event_type_id
        WHERE et.name='Jazz' AND e.id = :id
        LIMIT 1
    ";
    $stmt = $this->db->prepare($sql);
    $stmt->execute(['id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}
}