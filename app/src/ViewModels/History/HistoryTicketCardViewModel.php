<?php

namespace App\ViewModels\History;

final class HistoryTicketCardViewModel
{
    public function __construct(
        public readonly string $title,
        public readonly string $subtitle,
        public readonly float  $price,
        public readonly string $priceLabel,
        public readonly array  $perks,
        public readonly string $btnText,
        public readonly string $btnColor,
        public readonly string $btnTextColor,
        public readonly string $cardBg,
        public readonly string $borderColor,
        public readonly string $image,
    ) {}

    public static function fromArray(array $ticket, string $basePath = '/assets/history/'): self
    {
        $btnColor = $ticket['btn_color'] ?? '#24140C';

        return new self(
            title:        $ticket['title'] ?? '',
            subtitle:     $ticket['subtitle'] ?? '',
            price:        (float) ($ticket['price'] ?? 0),
            priceLabel:   $ticket['price_label'] ?? '',
            perks:        $ticket['perks'] ?? [],
            btnText:      $ticket['btn_text'] ?? 'Buy Ticket',
            btnColor:     $btnColor,
            btnTextColor: ($btnColor === '#24140C') ? '#FFFFFF' : '#24140C',
            cardBg:       $ticket['card_bg'] ?? '#FFFFFF',
            borderColor:  $ticket['border_color'] ?? '#24140C',
            image:        !empty($ticket['image']) ? $basePath . $ticket['image'] : '',
        );
    }
}
