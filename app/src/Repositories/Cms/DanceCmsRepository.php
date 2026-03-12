<?php

namespace App\Repositories\Cms;

use App\Framework\BaseRepository;
use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;

final class DanceCmsRepository extends BaseRepository
{
    public static function createDefault(): self
    {
        return new self();
    }

    public function savePage(Page $page): void
    {
        if ($page->id !== null && $page->id > 0) {
            $this->exec(
                'UPDATE pages
                 SET event_id = ?, event_type_id = ?, title = ?, slug = ?, created_by = ?
                 WHERE id = ?',
                [
                    $page->event_id,
                    $page->event_type_id,
                    $page->title,
                    $page->slug,
                    $page->created_by,
                    $page->id,
                ]
            );
            return;
        }

        $pageId = $this->insertId(
            'INSERT INTO pages (event_id, event_type_id, title, slug, created_by)
             VALUES (?, ?, ?, ?, ?)',
            [
                $page->event_id,
                $page->event_type_id,
                $page->title,
                $page->slug,
                $page->created_by,
            ]
        );

        $page->id = $pageId;
    }

    public function savePageSections(int $pageId, array $sections): void
    {
        foreach ($sections as $section) {
            if (!$section instanceof PageSection) {
                continue;
            }

            $sectionType = trim($section->section_type);
            if ($sectionType === '') {
                continue;
            }

            if ($section->id !== null && $section->id > 0) {
                $this->exec(
                    'UPDATE page_sections
                     SET section_type = ?, title = ?, content = ?, image_url = ?
                     WHERE id = ? AND page_id = ?',
                    [
                        $sectionType,
                        $section->title,
                        $section->content,
                        $section->image_url,
                        $section->id,
                        $pageId,
                    ]
                );
                continue;
            }

            $existing = $this->fetchOne(
                'SELECT id
                 FROM page_sections
                 WHERE page_id = ? AND section_type = ?
                 LIMIT 1',
                [$pageId, $sectionType]
            );

            if ($existing) {
                $existingId = (int)($existing['id'] ?? 0);

                $this->exec(
                    'UPDATE page_sections
                     SET title = ?, content = ?, image_url = ?
                     WHERE id = ? AND page_id = ?',
                    [
                        $section->title,
                        $section->content,
                        $section->image_url,
                        $existingId,
                        $pageId,
                    ]
                );

                $section->id = $existingId;
                $section->page_id = $pageId;
                continue;
            }

            $sectionId = $this->insertId(
                'INSERT INTO page_sections (page_id, section_type, title, content, image_url)
                 VALUES (?, ?, ?, ?, ?)',
                [
                    $pageId,
                    $sectionType,
                    $section->title,
                    $section->content,
                    $section->image_url,
                ]
            );

            $section->id = $sectionId;
            $section->page_id = $pageId;
        }
    }

    public function saveEvent(Event $event): void
    {
        if ($event->id !== null && $event->id > 0) {
            $this->exec(
                'UPDATE events
                 SET event_type_id = ?, title = ?, slug = ?, description = ?, hero_image = ?
                 WHERE id = ?',
                [
                    $event->event_type_id,
                    $event->title,
                    $event->slug,
                    $event->description,
                    $event->hero_image,
                    $event->id,
                ]
            );
            return;
        }

        $eventId = $this->insertId(
            'INSERT INTO events (event_type_id, title, slug, description, hero_image, created_by)
             VALUES (?, ?, ?, ?, ?, ?)',
            [
                $event->event_type_id,
                $event->title,
                $event->slug,
                $event->description,
                $event->hero_image,
                $event->created_by,
            ]
        );

        $event->id = $eventId;
    }

    public function saveSessions(int $eventId, array $sessions): void
    {
        foreach ($sessions as $session) {
            if (!$session instanceof Session) {
                continue;
            }

            if ($session->id !== null && $session->id > 0) {
                $this->exec(
                    'UPDATE sessions
                     SET location_id = ?, hall_id = ?, chef_id = ?, session_date = ?, start_time = ?, end_time = ?,
                         language = ?, total_seats = ?, available_seats = ?, remarks = ?
                     WHERE id = ? AND event_id = ?',
                    [
                        $session->location_id,
                        $session->hall_id,
                        $session->chef_id,
                        $session->session_date,
                        $session->start_time,
                        $session->end_time,
                        $session->language,
                        $session->total_seats,
                        $session->available_seats,
                        $session->remarks,
                        $session->id,
                        $eventId,
                    ]
                );
                continue;
            }

            $sessionId = $this->insertId(
                'INSERT INTO sessions (event_id, location_id, hall_id, chef_id, session_date, start_time, end_time, language, total_seats, available_seats, remarks)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
                [
                    $eventId,
                    $session->location_id,
                    $session->hall_id,
                    $session->chef_id,
                    $session->session_date,
                    $session->start_time,
                    $session->end_time,
                    $session->language,
                    $session->total_seats,
                    $session->available_seats,
                    $session->remarks,
                ]
            );

            $session->id = $sessionId;
            $session->event_id = $eventId;
        }
    }

    public function saveTicketPrices(array $ticketPrices): void
    {
        foreach ($ticketPrices as $ticketPrice) {
            if (!$ticketPrice instanceof TicketPrice) {
                continue;
            }

            if ($ticketPrice->session_id <= 0) {
                continue;
            }

            if ($ticketPrice->id !== null && $ticketPrice->id > 0) {
                $this->exec(
                    'UPDATE ticket_prices
                     SET session_id = ?, ticket_type_id = ?, price = ?, discount = ?
                     WHERE id = ?',
                    [
                        $ticketPrice->session_id,
                        $ticketPrice->ticket_type_id,
                        $ticketPrice->price,
                        $ticketPrice->discount,
                        $ticketPrice->id,
                    ]
                );
                continue;
            }

            $ticketPriceId = $this->insertId(
                'INSERT INTO ticket_prices (session_id, ticket_type_id, price, discount)
                 VALUES (?, ?, ?, ?)',
                [
                    $ticketPrice->session_id,
                    $ticketPrice->ticket_type_id,
                    $ticketPrice->price,
                    $ticketPrice->discount,
                ]
            );

            $ticketPrice->id = $ticketPriceId;
        }
    }

    public function replaceImages(int $eventId, array $images): void
    {
        $this->exec('DELETE FROM images WHERE event_id = ?', [$eventId]);

        foreach ($images as $image) {
            if (!$image instanceof Image) {
                continue;
            }

            $fileName = trim($image->file_name);
            if ($fileName === '') {
                continue;
            }

            $imageId = $this->insertId(
                'INSERT INTO images (event_id, file_name, image_type)
                 VALUES (?, ?, ?)',
                [
                    $eventId,
                    $fileName,
                    $image->image_type,
                ]
            );

            $image->id = $imageId;
            $image->event_id = $eventId;
        }
    }

    public function replaceSessionArtists(int $sessionId, array $artistIds): void
    {
        $this->exec('DELETE FROM session_artists WHERE session_id = ?', [$sessionId]);

        $sortOrder = 1;

        foreach ($artistIds as $artistId) {
            $artistId = (int)$artistId;
            if ($artistId <= 0) {
                continue;
            }

            $this->exec(
                'INSERT INTO session_artists (session_id, artist_id, sort_order)
                 VALUES (?, ?, ?)',
                [$sessionId, $artistId, $sortOrder]
            );

            $sortOrder++;
        }
    }
}