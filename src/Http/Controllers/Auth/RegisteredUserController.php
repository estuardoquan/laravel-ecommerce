<?php

namespace EQ\Laravel\Ecommerce\Http\Controllers\Auth;

use EQ\Laravel\Ecommerce\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration page.
     */
    public function render(): Response
    {
        return Inertia::render('auth/Register', []);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255'
            ],
            'email' => [
                Rule::unique('users'),
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
            ],
            'password' => [
                Rules\Password::defaults(),
                'required',
                'confirmed',
            ],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return to_route('home');
    }
}
