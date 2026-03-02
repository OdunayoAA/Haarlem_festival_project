<?php
namespace App\Services\Jazz;

use App\Framework\Database;
use App\Repositories\Jazz\JazzEventRepository;
use App\Repositories\Jazz\JazzSessionRepository;
use App\Repositories\Jazz\JazzTicketRepository;
use App\Repositories\Jazz\JazzPageRepository;
use App\Repositories\Jazz\JazzImageRepository;

final class JazzService
{
    private \PDO $pdo;

    private JazzEventRepository $events;
    private JazzSessionRepository $sessions;
    private JazzTicketRepository $tickets;
    private JazzPageRepository $pages;
    private JazzImageRepository $images;

    public function __construct()
    {
        $this->pdo = Database::pdo();

        $this->events   = new JazzEventRepository($this->pdo);
        $this->sessions = new JazzSessionRepository($this->pdo);
        $this->tickets  = new JazzTicketRepository($this->pdo);
        $this->pages    = new JazzPageRepository($this->pdo);
        $this->images   = new JazzImageRepository($this->pdo);
    }

    public function getIndexViewModel(): array
    {
        // CMS blocks for main Jazz page (optional)
        $page = $this->pages->findPageBySlug('jazz');
        $sections = $page ? $this->pages->findSectionsByPageId((int)$page['id']) : [];

        // Events (Jazz only)
        $events = $this->events->findAllJazzEvents();

        // Enrich each event with:
        // - card image
        // - next session
        // - min ticket price
        $cards = [];
        $days = [];

        foreach ($events as $e) {
            $eventId = (int)$e['id'];

            $nextSession = $this->sessions->findNextSessionForEvent($eventId);
            $minPrice = $this->tickets->findMinTicketPriceForEvent($eventId);

            $cardImage = $e['hero_image'] ?? null;
            if (!$cardImage) {
                $img = $this->images->findCardImageForEvent($eventId);
                $cardImage = $img['file_name'] ?? null;
            }

            if ($nextSession) {
                $days[] = $nextSession['session_date'];
            }

            $cards[] = [
                'id' => $eventId,
                'title' => $e['title'],
                'slug' => $e['slug'],
                'description' => $e['description'],
                'card_image' => $cardImage,
                'next_session' => $nextSession,
                'min_price' => $minPrice
            ];
        }

        $days = array_values(array_unique(array_filter($days)));
        sort($days);

        return [
            'sections' => $sections,
            'cards' => $cards,
            'days' => $days,
        ];
    }

    public function getDetailViewModel(string $slug): ?array
    {
        $event = $this->events->findBySlug($slug);
        if (!$event) return null;

        $eventId = (int)$event['id'];

        // CMS sections for this event page (optional)
        $page = $this->pages->findPageByEventId($eventId);
        $sections = $page ? $this->pages->findSectionsByPageId((int)$page['id']) : [];

        // Sessions with venue names
        $sessions = $this->sessions->findSessionsForEventWithVenue($eventId);

        // Add min ticket price per session (for session rows)
        foreach ($sessions as &$s) {
            $s['min_price'] = $this->tickets->findMinTicketPriceForSession((int)$s['id']);
        }
        unset($s);

        // Gallery images
        $gallery = $this->images->findGalleryImagesForEvent($eventId);

        return [
            'event' => $event,
            'sections' => $sections,
            'sessions' => $sessions,
            'gallery' => $gallery,
        ];
    }

    public function getTicketModalViewModel(int $sessionId): ?array
    {
        $header = $this->sessions->findSessionHeader($sessionId);
        if (!$header) return null;

        $ticketRows = $this->tickets->findTicketRowsForSession($sessionId);

        return [
            'header' => $header,
            'tickets' => $ticketRows
        ];
    }
}