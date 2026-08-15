<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_provisions_an_admin_from_configuration(): void
    {
        config()->set('admin.seed', [
            'name' => 'Server Administrator',
            'email' => 'server-admin@example.test',
            'password' => 'SecurePassword123!',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'server-admin@example.test')->firstOrFail();
        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('SecurePassword123!', $admin->password));
    }
}
