<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function users(): View
    {
        return view('admin.users', ['users' => User::orderBy('role')->orderBy('name')->get(), 'roles' => User::ROLES]);
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', 'in:' . implode(',', User::ROLES)]]);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'No puedes cambiar tu propio rol.');
        }
        $user->update($data);
        AuditLog::create(['user_id' => Auth::id(), 'action' => 'usuario.rol', 'detail' => "{$user->email} → {$data['role']}"]);

        return back()->with('ok', "Rol de {$user->name} actualizado.");
    }

    public function coupons(): View
    {
        return view('admin.coupons', ['coupons' => Coupon::orderBy('code')->get()]);
    }

    public function storeCoupon(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'alpha_num', 'max:20', 'unique:coupons,code'],
            'percent' => ['required', 'integer', 'between:1,90'],
        ]);
        Coupon::create(['code' => strtoupper($data['code']), 'percent' => $data['percent'], 'active' => true]);

        return back()->with('ok', 'Cupón creado.');
    }

    public function toggleCoupon(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['active' => ! $coupon->active]);
        return back()->with('ok', 'Cupón ' . ($coupon->active ? 'activado' : 'desactivado') . '.');
    }

    /** Muestra el uso de variables globales de PHP y la auditoría. */
    public function system(Request $request): View
    {
        $globals = [
            '$_SERVER[REQUEST_METHOD]' => $_SERVER['REQUEST_METHOD'] ?? '-',
            '$_SERVER[REQUEST_URI]' => $_SERVER['REQUEST_URI'] ?? '-',
            '$_SERVER[SERVER_SOFTWARE]' => $_SERVER['SERVER_SOFTWARE'] ?? '-',
            '$_SERVER[REMOTE_ADDR]' => $_SERVER['REMOTE_ADDR'] ?? '-',
            '$_SERVER[HTTP_USER_AGENT]' => $_SERVER['HTTP_USER_AGENT'] ?? '-',
            '$_GET' => json_encode($_GET),
            '$_POST' => json_encode(array_keys($_POST)),
            '$_COOKIE (nombres)' => implode(', ', array_keys($_COOKIE)) ?: '-',
            'PHP_VERSION' => PHP_VERSION,
        ];

        return view('admin.system', [
            'globals' => $globals,
            'session' => $request->session()->only(['visits', 'recent_pages', 'cart']),
            'logs' => AuditLog::with('user')->latest()->take(30)->get(),
        ]);
    }
}
