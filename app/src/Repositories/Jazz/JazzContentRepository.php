<?php
namespace App\Repositories\Jazz;

use PDO;
use App\Models\Jazz\JazzLandingContent;

final class JazzContentRepository
{
    public function __construct(private PDO $db) {}

    public function getLanding(): JazzLandingContent
    {
        $sql = "SELECT * FROM jazz_content WHERE id = 1 LIMIT 1";
        $row = $this->db->query($sql)->fetch(PDO::FETCH_ASSOC);

        // Fallbacks so page never breaks
        $row = $row ?: [
            'hero_title' => 'HAARLEM JAZZ',
            'hero_subtitle' => null,
            'hero_button_text' => null,
            'hero_button_link' => null,
            'hero_image' => null,
            'about_title' => null,
            'about_text' => null,
            'about_image' => null,
            'events_section_title' => null,
            'events_section_subtitle' => null,
        ];

        return new JazzLandingContent(
            heroTitle: (string)$row['hero_title'],
            heroSubtitle: $row['hero_subtitle'] ?? null,
            heroButtonText: $row['hero_button_text'] ?? null,
            heroButtonLink: $row['hero_button_link'] ?? null,
            heroImage: $row['hero_image'] ?? null,
            aboutTitle: $row['about_title'] ?? null,
            aboutText: $row['about_text'] ?? null,
            aboutImage: $row['about_image'] ?? null,
            eventsSectionTitle: $row['events_section_title'] ?? null,
            eventsSectionSubtitle: $row['events_section_subtitle'] ?? null
        );
    }
}