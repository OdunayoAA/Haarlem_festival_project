<?php

namespace App\Models\Order;

enum OrderLineType: string
{
    case Ticket = 'ticket';
    case FestivalPass = 'festival_pass';
}
