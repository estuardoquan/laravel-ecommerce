<?php

namespace EQ\Laravel\Ecommerce\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
}
