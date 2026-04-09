<?php

namespace App\Models\Commerce\Order;

enum OrderLineType: string
{
    case Ticket = 'ticket';
    case FestivalPass = 'festival_pass';
}
