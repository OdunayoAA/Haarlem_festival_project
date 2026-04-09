<?php

namespace App\Mappers\History;

use App\Models\Admin\History\HistoryLandingAboutInput;
use App\Models\Admin\History\HistoryLandingExploreInput;
use App\Models\Admin\History\HistoryLandingHeroInput;
use App\Models\Admin\History\HistoryLandingLocationsInput;
use App\Models\Admin\History\HistoryLandingPageInput;
use App\Models\Admin\History\HistoryLandingStrollInput;
use App\Models\Admin\History\HistoryLandingTicketsInput;
use App\Models\Admin\History\HistoryTicketCardInput;
use App\Models\Database\Content\PageSection;

final class HistoryLandingSectionMapper
{
    public function toInput(array $sections): HistoryLandingPageInput
    {
        return new HistoryLandingPageInput(
            $this->hero($sections['history_hero_banner']),
            $this->about($sections['history_about']),
            $this->explore($sections['history_explore']),
            $this->stroll($sections['history_stroll']),
            $this->locations($sections['history_locations']),
            $this->tickets($sections['history_tickets']),
        );
    }

    public function apply(array $sections, HistoryLandingPageInput $input, callable $store): void
    {
        $this->applyHero($sections['history_hero_banner'], $input->hero, $store);
        $this->applyAbout($sections['history_about'], $input->about, $store);
        $this->applyExplore($sections['history_explore'], $input->explore, $store);
        $this->applyStroll($sections['history_stroll'], $input->stroll);
        $this->applyLocations($sections['history_locations'], $input->locations);
        $this->applyTickets($sections['history_tickets'], $input->tickets, $store);
    }

    private function hero(PageSection $section): HistoryLandingHeroInput
    {
        $payload = $this->payload($section->content);
        return new HistoryLandingHeroInput($this->text($payload, 'hero_text_top'), $this->text($payload, 'hero_text_middle'), $this->text($payload, 'hero_text_bottom'), trim((string) ($section->buttonText ?? '')), trim((string) ($section->buttonUrl ?? '')), trim((string) ($section->imageUrl ?? '')), sphereImageUrl: $this->text($payload, 'sphere_image'), sphereCaption: $this->text($payload, 'sphere_caption'));
    }

    private function about(PageSection $section): HistoryLandingAboutInput
    {
        $payload = $this->payload($section->content);
        return new HistoryLandingAboutInput(trim((string) ($section->labelText ?? '')), trim((string) ($section->title ?? '')), $this->text($payload, 'about_body'), $this->text($payload, 'card_image'), cardBulletText: $this->text($payload, 'card_bullet_text'), cardHeading: $this->text($payload, 'card_heading'));
    }

    private function explore(PageSection $section): HistoryLandingExploreInput
    {
        $payload = $this->payload($section->content);
        return new HistoryLandingExploreInput(trim((string) ($section->labelText ?? '')), trim((string) ($section->title ?? '')), $this->text($payload, 'body_text'), trim((string) ($section->buttonText ?? '')), trim((string) ($section->buttonUrl ?? '')), $this->text($payload, 'grid_0_0_image'), topLeftText: $this->text($payload, 'grid_0_0_text'), topRightText: $this->text($payload, 'grid_0_1_text'), bottomLeftText: $this->text($payload, 'grid_1_0_text'), bottomRightImageUrl: $this->text($payload, 'grid_1_1_image'), bottomRightText: $this->text($payload, 'grid_1_1_text'));
    }

    private function stroll(PageSection $section): HistoryLandingStrollInput
    {
        $payload = $this->payload($section->content);
        return new HistoryLandingStrollInput(trim((string) ($section->title ?? '')), $this->text($payload, 'subtitle'));
    }

    private function locations(PageSection $section): HistoryLandingLocationsInput
    {
        return new HistoryLandingLocationsInput($this->text($this->payload($section->content), 'viewButtonLabel'));
    }

    private function tickets(PageSection $section): HistoryLandingTicketsInput
    {
        $payload = $this->payload($section->content);
        $cards = is_array($payload['tickets'] ?? null) ? array_values($payload['tickets']) : [];
        return new HistoryLandingTicketsInput(trim((string) ($section->title ?? '')), $this->text($payload, 'intro'), $this->ticket($cards[0] ?? []), $this->ticket($cards[1] ?? []), $this->lines($payload['days'] ?? []), $this->lines($payload['times'] ?? []), $this->lines($payload['languages'] ?? []), (int) ($payload['max_spots'] ?? 0), (int) ($payload['event_id'] ?? 0));
    }

    private function ticket(array $row): HistoryTicketCardInput
    {
        $perks = array_values(array_filter(is_array($row['perks'] ?? null) ? $row['perks'] : [], 'is_string'));
        return new HistoryTicketCardInput(trim((string) ($row['title'] ?? '')), trim((string) ($row['subtitle'] ?? '')), trim((string) ($row['price_label'] ?? '')), (string) ($row['price'] ?? ''), trim((string) ($perks[0] ?? '')), trim((string) ($perks[1] ?? '')), trim((string) ($perks[2] ?? '')), trim((string) ($row['image'] ?? '')));
    }

    private function applyHero(PageSection $section, HistoryLandingHeroInput $input, callable $store): void
    {
        $section->button_text = $this->nullable($input->buttonText);
        $section->button_url = $this->nullable($input->buttonUrl);
        $section->image_url = $store($input->backgroundImageUrl, $input->backgroundImageUpload);
        $section->content = $this->json(['hero_text_top' => $input->heroTextTop, 'hero_text_middle' => $input->heroTextMiddle, 'hero_text_bottom' => $input->heroTextBottom, 'sphere_image' => $store($input->sphereImageUrl, $input->sphereImageUpload), 'sphere_caption' => $input->sphereCaption]);
    }

    private function applyAbout(PageSection $section, HistoryLandingAboutInput $input, callable $store): void
    {
        $section->label_text = $this->nullable($input->labelText);
        $section->title = $this->nullable($input->heading);
        $section->content = $this->json(['card_image' => $store($input->cardImageUrl, $input->cardImageUpload), 'card_bullet_text' => $input->cardBulletText, 'card_heading' => $input->cardHeading, 'about_body' => $input->body]);
    }

    private function applyExplore(PageSection $section, HistoryLandingExploreInput $input, callable $store): void
    {
        $section->label_text = $this->nullable($input->labelText);
        $section->title = $this->nullable($input->heading);
        $section->button_text = $this->nullable($input->buttonText);
        $section->button_url = $this->nullable($input->buttonUrl);
        $section->content = $this->json(['body_text' => $input->bodyText, 'grid_0_0_image' => $store($input->topLeftImageUrl, $input->topLeftImageUpload), 'grid_0_0_text' => $input->topLeftText, 'grid_0_1_text' => $input->topRightText, 'grid_1_0_text' => $input->bottomLeftText, 'grid_1_1_image' => $store($input->bottomRightImageUrl, $input->bottomRightImageUpload), 'grid_1_1_text' => $input->bottomRightText]);
    }

    private function applyStroll(PageSection $section, HistoryLandingStrollInput $input): void
    {
        $section->title = $this->nullable($input->heading);
        $section->content = $this->json(['subtitle' => $input->subtitle]);
    }

    private function applyLocations(PageSection $section, HistoryLandingLocationsInput $input): void
    {
        $payload = $this->payload($section->content);
        $payload['viewButtonLabel'] = $input->viewButtonLabel;
        $section->content = $this->json($payload);
    }

    private function applyTickets(PageSection $section, HistoryLandingTicketsInput $input, callable $store): void
    {
        $payload = $this->payload($section->content);
        $tickets = is_array($payload['tickets'] ?? null) ? array_values($payload['tickets']) : [[], []];
        $section->title = $this->nullable($input->heading);
        $section->content = $this->json([
            'intro' => $input->intro,
            'tickets' => [$this->ticketRow($tickets[0] ?? [], $input->regularTicket, $store), $this->ticketRow($tickets[1] ?? [], $input->familyTicket, $store)],
            'days' => $this->list($input->daysText),
            'times' => $this->list($input->timesText),
            'languages' => $this->list($input->languagesText),
            'max_spots' => $input->maxSpots,
            'event_id' => $input->eventId,
        ]);
    }

    private function ticketRow(array $stored, HistoryTicketCardInput $input, callable $store): array
    {
        $stored['title'] = $input->title;
        $stored['subtitle'] = $input->subtitle;
        $stored['price'] = (float) $input->price;
        $stored['price_label'] = $input->priceLabel;
        $stored['perks'] = array_values(array_filter([$input->perkOne, $input->perkTwo, $input->perkThree], fn(string $item): bool => trim($item) !== ''));
        $stored['image'] = $store($input->imageUrl, $input->imageUpload);
        return $stored;
    }

    private function payload(?string $content): array
    {
        $decoded = json_decode(trim((string) $content), true);
        return is_array($decoded) ? $decoded : [];
    }

    private function json(array $payload): string
    {
        return (string) json_encode($payload, JSON_UNESCAPED_SLASHES);
    }

    private function text(array $payload, string $key): string
    {
        return is_string($payload[$key] ?? null) ? trim((string) $payload[$key]) : '';
    }

    private function lines(mixed $value): string
    {
        return is_array($value) ? implode("\n", array_map(static fn(mixed $item): string => trim((string) $item), $value)) : '';
    }

    private function list(string $value): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[\r\n,]+/', $value) ?: []), static fn(string $item): bool => $item !== ''));
    }

    private function nullable(string $value): ?string
    {
        $trimmed = trim($value);
        return $trimmed === '' ? null : $trimmed;
    }
}
