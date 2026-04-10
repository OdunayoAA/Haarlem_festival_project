<?php

namespace App\ViewModels\Admin\Orders;

final class TicketScannerPageViewModel
{
    public function __construct(
        public readonly ?TicketScanResultViewModel $result,
        public readonly string $title = 'Ticket Scanner - Haarlem Festival CMS',
        public readonly array $css = ['/css/admin/cms-dashboard.css', '/css/orders/orders.css'],
    ) {}

    // Builds the scanner page viewmodel from the optional scan result. //
    public static function fromResult(?TicketScanResultViewModel $result): self
    {
        return new self($result);
    }
}
