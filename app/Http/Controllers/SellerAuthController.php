<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class SellerAuthController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        if ($request->user('seller')?->seller?->status === 'approved') {
            return redirect()->route('vendor.dashboard');
        }

        return view('seller.login');
    }

    public function store(Request $request): RedirectResponse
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

        $guard = Auth::guard('seller');
        if (! $guard->attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return $this->loginFailure($request, 'These credentials do not match an approved seller account.');
        }

        $user = $request->user('seller');
        if ($user->is_admin || $user->seller?->status !== 'approved') {
            $guard->logout();
            RateLimiter::hit($throttleKey, 60);

            return $this->loginFailure($request, 'These credentials do not match an approved seller account.');
        }

        $request->session()->regenerate();
        RateLimiter::clear($throttleKey);

        return redirect()->intended(route('vendor.dashboard'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('seller')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('seller.login');
    }

    private function loginFailure(Request $request, string $message): RedirectResponse
    {
        return redirect()
            ->route('seller.login')
            ->withErrors(['email' => $message])
            ->withInput($request->only('email'));
    }
}
