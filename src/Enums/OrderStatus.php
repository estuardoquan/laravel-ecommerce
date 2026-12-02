<?php

namespace EQ\LaravelEcommerce\Enums;

enum OrderStatus: string
{
    case Pending = 'pending';
    case Paid = 'paid';
}
