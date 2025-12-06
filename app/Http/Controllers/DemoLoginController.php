<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoLoginController extends Controller
{
    public function login(Request $request, $role)
    {
        // Hanya aktif di non-production (development/testing)
        if (app()->environment('production')) {
            abort(403, 'Demo login tidak tersedia pada environment production.');
        }

        $map = [
            'admin' => 'admin@example.com',
            'gudang' => 'gudang@example.com',
            'user' => 'user@example.com',
            'test' => 'test@example.com',
        ];

        $role = strtolower($role);
        if (! isset($map[$role])) {
            abort(404);
        }

        $email = $map[$role];
        $user = \App\Models\User::where('email', $email)->first();
        if (! $user) {
            abort(404, 'User demo tidak ditemukan. Jalankan seeder terlebih dahulu.');
        }

        Auth::login($user);
        return redirect()->route('dashboard');
    }
}
