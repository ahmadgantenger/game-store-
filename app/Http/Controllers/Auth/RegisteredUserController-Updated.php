<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\ResponsiveAuthView;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    use ResponsiveAuthView;

    /**
     * Display the registration view.
     * 
     * Automatically shows mobile view if request is from mobile device.
     * Falls back to desktop view for tablets and desktops.
     */
    public function create(Request $request): View
    {
        // Use trait method to get appropriate view based on device
        $view = $this->getAuthView('register', $request);

        return view($view);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user', // Default role for new users
        ]);

        event(new Registered($user));

        // Automatically log in after registration
        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
