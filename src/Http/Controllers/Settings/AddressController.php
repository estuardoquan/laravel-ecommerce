<?php

namespace EQ\Laravel\Ecommerce\Http\Controllers\Settings;

use EQ\Laravel\Ecommerce\Http\Controllers\Controller;
use EQ\Laravel\Ecommerce\Http\Requests\Settings\AddressStoreRequest;
use EQ\Laravel\Ecommerce\Models\Address;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;


class AddressController extends Controller
{
    /**
     * Show the user's addresses settings page.
     */
    public function render(): Response
    {
        return Inertia::render('settings/Addresses');
    }

    public function store(AddressStoreRequest $request)
    {
        $address = new Address($request->validated());

        $address->addressable()->associate($request->user());

        $address->save();


        // return response('lol');
    }
}
