<?php
namespace App\Repositories\Jazz;

use App\Framework\BaseRepository;

class JazzRepository extends BaseRepository implements IJazzRepository
{
      public static function createDefault(): self
      {
            return new self();
      }
    
      public function getArtistCards(): array
      {
            $events = $this->fetchJazzCardBaseRows();
            $sessionsByEvent = $this->fetchJazzCardSessionsGrouped();

            foreach ($events as &$event) {
                  $eventId = (int)$event['id'];
                  $event['sessions'] = $sessionsByEvent[$eventId] ?? [];
            }

            unset($event);

            return $events;
      }

      private function fetchJazzCardBaseRows(): array
      {
            return $this->fetchAll("
                  SELECT
                        e.id,
                        e.title,
                        e.slug,
                        e.description,
                        img.file_name AS card_image,
                        MIN(tp.price) AS min_price
                  FROM events e
                  JOIN event_types et
                        ON et.id = e.event_type_id
                  LEFT JOIN sessions s
                        ON s.event_id = e.id
                  LEFT JOIN ticket_prices tp
                        ON tp.session_id = s.id
                  LEFT JOIN images img
                        ON img.event_id = e.id
                        AND img.image_type = 'card_image'
                  WHERE et.name = 'Jazz'
                  GROUP BY
                  e.id, e.title, e.slug, e.description, img.file_name
                  ORDER BY e.title ASC
            ");
      }

      private function fetchJazzCardSessionsGrouped(): array
      {
            $sessions = $this->fetchAll("
                  SELECT
                        s.event_id,
                        s.session_date,
                        s.start_time,
                        s.end_time
                  FROM sessions s
                  JOIN events e
                        ON e.id = s.event_id
                  JOIN event_types et
                        ON et.id = e.event_type_id
                  WHERE et.name = 'Jazz'
                  ORDER BY s.session_date ASC, s.start_time ASC
            ");

            return $this->groupSessionsByEvent($sessions, 2);
      }

      private function groupSessionsByEvent(array $sessions, int $maxPerEvent = 2): array
      {
            $sessionsByEvent = [];

            foreach ($sessions as $session) {
                  $eventId = (int)$session['event_id'];

                  if (!isset($sessionsByEvent[$eventId])) {
                        $sessionsByEvent[$eventId] = [];
                  }

                  if (count($sessionsByEvent[$eventId]) >= $maxPerEvent) {
                        continue;
                  }

                  $sessionsByEvent[$eventId][] = [
                        'session_date' => $session['session_date'],
                        'start_time'   => $session['start_time'],
                        'end_time'     => $session['end_time'],
                  ];
            }

            return $sessionsByEvent;
      }

      public function getFestivalPasses(): array
      {
            return $this->fetchAll("
                  SELECT
                        fp.id,
                        fp.title,
                        fp.subtitle,
                        fp.description,
                        fp.price,
                        fp.badge_text,
                        fp.disclaimer,
                        fp.image_url,
                        fp.button_text,
                        fp.button_url,
                        fp.sort_order,
                        fp.is_visible
                        FROM festival_passes fp
                              JOIN event_types et
                              ON et.id = fp.event_type_id
                  WHERE et.name = 'Jazz'
                        AND fp.is_visible = 1
                  ORDER BY fp.sort_order ASC, fp.id ASC
            ");
      }

      public function getEventHero(int $eventId): ?array
      {
            return $this->fetchOne("
            SELECT
                  e.id,
                  e.title,
                  e.slug,
                  e.description,
                  hero.file_name AS detail_hero,
                  e.promo_video_url,
                  e.promo_video_thumbnail
            FROM events e
                  LEFT JOIN images hero
                  ON hero.event_id = e.id
            AND hero.image_type = 'detail_hero'
            WHERE e.id = ?
            LIMIT 1
            ", [$eventId]);
      }

      public function getEventMeta(int $eventId): array
      {
            return $this->fetchAll("
                  SELECT
                        s.id,
                        s.session_date,
                        s.start_time,
                        s.end_time,
                        s.language,
                        s.available_seats,
                        s.total_seats,
                        l.name AS location_name,
                        l.address,
                        l.city,
                        h.name AS hall_name,
                        MIN(tp.price) AS min_price
                  FROM sessions s
                  JOIN locations l
                        ON l.id = s.location_id
                  LEFT JOIN halls h
                        ON h.id = s.hall_id
                  LEFT JOIN ticket_prices tp
                        ON tp.session_id = s.id
                  WHERE s.event_id = ?
                  GROUP BY
                        s.id,
                        s.session_date,
                        s.start_time,
                        s.end_time,
                        s.language,
                        s.available_seats,
                        s.total_seats,
                        l.name,
                        l.address,
                        l.city,
                        h.name
                  ORDER BY s.session_date ASC, s.start_time ASC
            ", [$eventId]);
      }

      public function getEventDescription(int $eventId): ?array
      {
            return $this->fetchOne("
                  SELECT
                        e.id,
                        e.title,
                        e.description
                  FROM events e
                  WHERE e.id = ?
                  LIMIT 1
            ", [$eventId]);
      }

      public function getEventAlbums(int $eventId): array
      {
            return $this->fetchAll("
                  SELECT DISTINCT
                        aa.id,
                        aa.title,
                        aa.release_date,
                        aa.description,
                        aa.cover_image,
                        aa.listen_url,
                        a.name AS artist_name,
                        aa.sort_order,
                        aa.button_text
                  FROM artist_albums aa
                  JOIN artists a
                        ON a.id = aa.artist_id
                  JOIN session_artists sa
                        ON sa.artist_id = a.id
                  JOIN sessions s
                        ON s.id = sa.session_id
                  WHERE s.event_id = ?
                  ORDER BY aa.sort_order ASC, aa.release_date DESC, aa.title ASC
            ", [$eventId]);
      }
      
      public function getEventGallery(int $eventId): array
      {
            return $this->fetchAll("
                  SELECT
                  i.id,
                  i.file_name,
                  i.image_type
            FROM images i
            WHERE i.event_id = ?
                  AND i.image_type IN ('gallery_1', 'gallery_2', 'gallery_3', 'gallery_4')
            ORDER BY i.id ASC
            ", [$eventId]);
      }
}