<?php

namespace EQ\Laravel\Ecommerce\Payments;

enum ChargeStatus: string
{
    case Succeeded = 'succeeded';
    case AuthenticationRequired = 'authentication_required';
    case Failed = 'failed';
}
