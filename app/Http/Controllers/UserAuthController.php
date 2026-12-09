<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class UserAuthController extends Controller
{
    public function createLogin(Request $request): View|RedirectResponse
    {
        if ($request->user('web')) {
            return redirect()->route('home');
        }

        return view('login');
    }

    public function createRegistration(Request $request): View|RedirectResponse
    {
        if ($request->user('web')) {
            return redirect()->route('home');
        }

        return view('register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'digits:10'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => strtolower($data['email']),
            'phone' => $data['phone'],
            'password' => $data['password'],
        ]);

        Auth::guard('web')->login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);
        $credentials['email'] = strtolower(trim($credentials['email']));

        $throttleKey = $credentials['email'].'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return $this->loginFailure(
                $request,
                "Too many login attempts. Please try again in {$seconds} seconds."
            );
        }

        $guard = Auth::guard('web');
        if (! $guard->attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return $this->loginFailure($request, 'These credentials do not match an account.');
        }

        if ($request->user('web')->is_admin) {
            $guard->logout();
            RateLimiter::hit($throttleKey, 60);

            return $this->loginFailure($request, 'These credentials do not match an account.');
        }

        $request->session()->regenerate();
        RateLimiter::clear($throttleKey);

        return redirect()->intended(route('home'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function loginFailure(Request $request, string $message): RedirectResponse
    {
        return redirect()
            ->route('login')
            ->withErrors(['email' => $message])
            ->withInput($request->only('email'));
    }
}
