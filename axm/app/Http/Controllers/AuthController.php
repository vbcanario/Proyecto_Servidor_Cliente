<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Email o contraseña incorrectos.']);
        }

        $request->session()->regenerate();

        // Cada rol aterriza en su zona de trabajo.
        $home = match (Auth::user()->role) {
            'administrador' => route('admin.products.index'),
            'empleado' => route('staff.orders'),
            'socio' => route('partners.dashboard'),
            default => route('home'),
        };

        return redirect()->intended($home);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Los registros públicos siempre son clientes.
        $user = User::create($data + ['role' => 'cliente']);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('home')->with('ok', '¡Bienvenido a AXM, ' . $user->name . '!');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
