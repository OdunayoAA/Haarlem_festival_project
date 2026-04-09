<?php

namespace App\Mappers\Story;

use App\Models\Admin\Story\StoryEventFormInput;
use App\Models\Admin\Story\StoryEventSessionInput;
use App\Models\Admin\Story\StoryEventTicketPriceInput;
use App\Models\Database\Commerce\TicketType;
use App\Models\Database\Event\Event;
use App\Services\Admin\Support\AdminUploadStorage;

final class StoryEventFormMapper
{
    public function __construct(private AdminUploadStorage $uploads) {}

    /**
     * @param StoryEventSessionInput[] $sessions
     */
    public function fromEvent(Event $event, array $sessions): StoryEventFormInput
    {
        return new StoryEventFormInput($event->title, (string) ($event->description ?? ''), (string) ($event->hero_image ?? ''), $sessions);
    }

    /**
     * @param TicketType[] $ticketTypes
     */
    public function fromRequest(array $post, array $files, StoryEventFormInput $fallback, array $ticketTypes): StoryEventFormInput
    {
        return new StoryEventFormInput(
            trim((string) ($post['title'] ?? '')),
            trim((string) ($post['description'] ?? '')),
            trim((string) ($post['current_card_image'] ?? $fallback->heroImage)),
            $this->sessions((array) ($post['sessions'] ?? []), $ticketTypes),
            $this->uploads->mapUpload($files, 'card_image_upload'),
        );
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @param TicketType[] $ticketTypes
     * @return StoryEventSessionInput[]
     */
    private function sessions(array $rows, array $ticketTypes): array
    {
        return array_values(array_map(fn(array $row): StoryEventSessionInput => $this->session($row, $ticketTypes), $rows));
    }

    /**
     * @param TicketType[] $ticketTypes
     */
    private function session(array $row, array $ticketTypes): StoryEventSessionInput
    {
        return new StoryEventSessionInput(
            $this->intOrNull($row['id'] ?? null),
            trim((string) ($row['location_id'] ?? '')),
            trim((string) ($row['session_date'] ?? '')),
            trim((string) ($row['start_time'] ?? '')),
            trim((string) ($row['end_time'] ?? '')),
            trim((string) ($row['language'] ?? '')),
            trim((string) ($row['total_seats'] ?? '')),
            trim((string) ($row['available_seats'] ?? '')),
            trim((string) ($row['remarks'] ?? '')),
            $this->prices((array) ($row['ticket_prices'] ?? []), $ticketTypes),
        );
    }

    /**
     * @param array<int, array<string, mixed>> $rows
     * @param TicketType[] $ticketTypes
     * @return StoryEventTicketPriceInput[]
     */
    private function prices(array $rows, array $ticketTypes): array
    {
        return array_map(fn(TicketType $type): StoryEventTicketPriceInput => $this->price($rows, (int) ($type->id ?? 0), $type->name), $ticketTypes);
    }

    private function price(array $rows, int $ticketTypeId, string $ticketTypeName): StoryEventTicketPriceInput
    {
        foreach ($rows as $row) {
            if ((int) ($row['ticket_type_id'] ?? 0) === $ticketTypeId) {
                return new StoryEventTicketPriceInput($ticketTypeId, $ticketTypeName, trim((string) ($row['price'] ?? '')), trim((string) ($row['discount'] ?? '')));
            }
        }

        return new StoryEventTicketPriceInput($ticketTypeId, $ticketTypeName, '', '');
    }

    private function intOrNull(mixed $value): ?int
    {
        return is_scalar($value) && ctype_digit((string) $value) ? (int) $value : null;
    }
}
