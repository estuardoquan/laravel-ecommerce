<?php

namespace EQ\LaravelEcommerce\Payments;

enum ChargeStatus: string
{
    case Succeeded = 'succeeded';
    case AuthenticationRequired = 'authentication_required';
    case Failed = 'failed';
}
