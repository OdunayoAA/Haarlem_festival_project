<?php
namespace App\Repositories\Jazz;

use PDO;

final class JazzPageRepository
{
    public function __construct(private PDO $db) {}

    public function findPageBySlug(string $slug): ?array
    {
        $sql = "SELECT * FROM pages WHERE slug = :slug LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findPageByEventId(int $eventId): ?array
    {
        $sql = "SELECT * FROM pages WHERE event_id = :eid LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['eid' => $eventId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function findSectionsByPageId(int $pageId): array
    {
        $sql = "SELECT * FROM page_sections WHERE page_id = :pid ORDER BY id ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['pid' => $pageId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findPageById(int $id): ?array
{
    $stmt = $this->db->prepare("SELECT * FROM pages WHERE id=:id LIMIT 1");
    $stmt->execute(['id'=>$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    return $row ?: null;
}

public function createPage(?int $eventId, string $title, string $slug, int $createdBy): int
{
    $sql = "INSERT INTO pages (event_id, title, slug, created_by) VALUES (:eid, :title, :slug, :cb)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        'eid' => $eventId,
        'title' => $title,
        'slug' => $slug,
        'cb' => $createdBy
    ]);
    return (int)$this->db->lastInsertId();
}

public function updateSection(int $id, string $type, ?string $title, ?string $content, ?string $imageUrl): void
{
    $sql = "UPDATE page_sections
            SET section_type=:t, title=:title, content=:c, image_url=:img
            WHERE id=:id";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        't' => $type,
        'title' => $title,
        'c' => $content,
        'img' => $imageUrl,
        'id' => $id
    ]);
}

public function createSection(int $pageId, string $type, ?string $title, ?string $content, ?string $imageUrl): int
{
    $sql = "INSERT INTO page_sections (page_id, section_type, title, content, image_url)
            VALUES (:pid, :t, :title, :c, :img)";
    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        'pid' => $pageId,
        't' => $type,
        'title' => $title,
        'c' => $content,
        'img' => $imageUrl
    ]);
    return (int)$this->db->lastInsertId();
}

public function deleteSection(int $sectionId): void
{
    $stmt = $this->db->prepare("DELETE FROM page_sections WHERE id=:id");
    $stmt->execute(['id' => $sectionId]);
}
}