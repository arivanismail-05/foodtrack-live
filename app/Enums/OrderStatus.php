<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Placed = 'placed';
    case Cooking = 'cooking';
    case OnTheWay = 'on_the_way';
    case Delivered = 'delivered';
}
