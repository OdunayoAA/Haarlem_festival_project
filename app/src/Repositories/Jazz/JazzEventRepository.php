<?php

namespace App\Repositories\Jazz;

use PDO;
use App\Models\Jazz\JazzEventCard;

final class JazzEventRepository
{
    public function __construct(private PDO $db) {}

    public function getAll(): array
    {
        $stmt = $this->db->query("
            SELECT *
            FROM events
            WHERE event_type_id = 1 -- assuming Jazz = 1
            ORDER BY created_at DESC
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    /** @return JazzEventCard[] */
    public function getAllCards(): array
    {
        // If you have event_types table, safest is join by name = 'Jazz'
        $sql = "
            SELECT
              e.id,
              e.title,
              e.slug,
              e.description,
              e.hero_image,
              e.created_at
            FROM events e
            JOIN event_types et ON et.id = e.event_type_id
            WHERE et.name = 'Jazz'
            ORDER BY e.created_at DESC
        ";
        $rows = $this->db->query($sql)->fetchAll(PDO::FETCH_ASSOC) ?: [];

        // We’re using existing columns. If you later add subtitle/card_image/etc,
        // update mapping here.
        return array_map(function ($r) {
            return new JazzEventCard(
                id: (int)$r['id'],
                title: (string)$r['title'],
                slug: (string)$r['slug'],
                subtitle: null,                 // add later (events.subtitle)
                cardImage: $r['hero_image'] ?? null,  // use hero as card image for now
                cardDescription: $r['description'] ?? null,
                priceFrom: null,               // add later (or compute from ticket_prices)
                durationMinutes: null          // add later
            );
        }, $rows);
    }

    public function getById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM events WHERE id = :id LIMIT 1
        ");
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function create(array $data): int
    {
        $sql = "
            INSERT INTO events (
                event_type_id,
                title,
                subtitle,
                slug,
                description,
                hero_image,
                card_image,
                price_from,
                duration_minutes,
                created_by
            ) VALUES (
                1,
                :title,
                :subtitle,
                :slug,
                :description,
                :hero_image,
                :card_image,
                :price_from,
                :duration,
                1
            )
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'title' => $data['title'],
            'subtitle' => $data['subtitle'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'hero_image' => $data['hero_image'],
            'card_image' => $data['card_image'],
            'price_from' => $data['price_from'],
            'duration' => $data['duration_minutes']
        ]);

        return (int)$this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = "
            UPDATE events SET
                title = :title,
                subtitle = :subtitle,
                slug = :slug,
                description = :description,
                hero_image = :hero_image,
                card_image = :card_image,
                price_from = :price_from,
                duration_minutes = :duration
            WHERE id = :id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'subtitle' => $data['subtitle'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'hero_image' => $data['hero_image'],
            'card_image' => $data['card_image'],
            'price_from' => $data['price_from'],
            'duration' => $data['duration_minutes']
        ]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->db->prepare("DELETE FROM events WHERE id = :id");
        $stmt->execute(['id' => $id]);
    }
}