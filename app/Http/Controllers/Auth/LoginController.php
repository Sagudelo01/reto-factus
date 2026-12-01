<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(): View|RedirectResponse
    {
        if (request()->session()->get('demo_authenticated')) {
            return redirect()->route('invoices.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $expected = config('services.demo_auth');

        $valid = $expected['username']
            && hash_equals((string) $expected['username'], $credentials['username'])
            && hash_equals((string) $expected['password'], $credentials['password']);

        if (! $valid) {
            return back()
                ->withErrors(['username' => 'Usuario o contraseña incorrectos.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();
        $request->session()->put('demo_authenticated', true);

        return redirect()->intended(route('invoices.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget('demo_authenticated');
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
