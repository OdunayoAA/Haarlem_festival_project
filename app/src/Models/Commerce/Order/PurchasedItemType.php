<?php

namespace App\Models\Commerce\Order;

enum PurchasedItemType: string
{
    case Ticket = 'ticket';
    case FestivalPass = 'festival_pass';
}
