<?php

namespace App\Repositories\Cms;

use App\Framework\BaseRepository;
use App\Models\Event;
use App\Models\Image;
use App\Models\Page;
use App\Models\PageSection;
use App\Models\Session;
use App\Models\TicketPrice;

final class StoryCmsRepository extends BaseRepository implements IStoryCmsRepository
{
    // Create default cms repository instance.
    public static function createDefault(): self
    {
        return new self();
    }

    // Save one page.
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

    // Save one or more sections for a page.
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

    // Save one event.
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

    // Replace all sessions for one event.
    public function replaceSessions(int $eventId, array $sessions): void
    {
        $this->exec(
            'DELETE tp
             FROM ticket_prices tp
             INNER JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id = ?',
            [$eventId]
        );
        $this->exec('DELETE FROM sessions WHERE event_id = ?', [$eventId]);

        foreach ($sessions as $session) {
            if (!$session instanceof Session) {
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

    // Replace all ticket prices for one event.
    public function replaceTicketPrices(int $eventId, array $ticketPrices): void
    {
        $this->exec(
            'DELETE tp
             FROM ticket_prices tp
             INNER JOIN sessions s ON s.id = tp.session_id
             WHERE s.event_id = ?',
            [$eventId]
        );

        foreach ($ticketPrices as $ticketPrice) {
            if (!$ticketPrice instanceof TicketPrice || $ticketPrice->session_id <= 0) {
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

    // Replace all images for one event.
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
}
