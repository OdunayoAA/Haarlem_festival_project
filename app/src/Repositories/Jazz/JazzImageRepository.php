<?php
namespace App\Repositories\Jazz;

use PDO;

final class JazzImageRepository
{
    public function __construct(private PDO $db) {}

    public function findCardImageForEvent(int $eventId): ?array
    {
        $sql = "
            SELECT * FROM images
            WHERE event_id = :eid AND image_type = 'card'
            ORDER BY id DESC
            LIMIT 1
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['eid' => $eventId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findGalleryImagesForEvent(int $eventId): array
    {
        $sql = "
            SELECT * FROM images
            WHERE event_id = :eid AND image_type = 'gallery'
            ORDER BY id ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['eid' => $eventId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}