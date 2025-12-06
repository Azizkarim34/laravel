<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class TestUsersSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        $admin = User::firstOrNew(['email' => 'admin@example.com']);
        $admin->name = 'Admin';
        $admin->password = Hash::make('secret123');
        $admin->email_verified_at = $admin->email_verified_at ?: now();
        $admin->role = 'admin';
        $admin->save();

        // Gudang/Kasir user
        $gudang = User::firstOrNew(['email' => 'gudang@example.com']);
        $gudang->name = 'Gudang';
        $gudang->password = Hash::make('secret123');
        $gudang->email_verified_at = $gudang->email_verified_at ?: now();
        $gudang->role = 'gudang';
        $gudang->save();

        // Regular user
        $user = User::firstOrNew(['email' => 'user@example.com']);
        $user->name = 'User';
        $user->password = Hash::make('secret123');
        $user->email_verified_at = $user->email_verified_at ?: now();
        $user->role = 'user';
        $user->save();

        // Test/demo user
        $test = User::firstOrNew(['email' => 'test@example.com']);
        $test->name = 'Test';
        $test->password = Hash::make('secret123');
        $test->email_verified_at = $test->email_verified_at ?: now();
        $test->role = 'test';
        $test->save();
    }
}
