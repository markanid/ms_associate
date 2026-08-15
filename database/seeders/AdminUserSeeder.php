<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $credentials = [
            'name' => config('admin.seed.name'),
            'email' => config('admin.seed.email'),
            'password' => config('admin.seed.password'),
        ];

        $validator = Validator::make($credentials, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:12'],
        ]);

        if ($validator->fails()) {
            throw new RuntimeException(
                'Set ADMIN_NAME, ADMIN_EMAIL, and a 12+ character ADMIN_PASSWORD in .env before running the admin seeder.'
            );
        }

        $admin = User::firstOrNew(['email' => $credentials['email']]);
        $admin->name = $credentials['name'];
        $admin->is_admin = true;

        if (! $admin->exists) {
            $admin->password = Hash::make($credentials['password']);
        }

        $admin->save();
    }
}
