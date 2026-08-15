<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class CreateAdminUser extends Command
{
    protected $signature = 'admin:create
        {email? : Administrator email address}
        {--name= : Administrator display name}
        {--generate : Generate and display a one-time password}';

    protected $description = 'Create or promote an administrator account';

    public function handle(): int
    {
        $email = $this->argument('email') ?: $this->ask('Email address');
        $name = $this->option('name') ?: $this->ask('Display name', 'Administrator');
        $password = $this->option('generate') ? Str::password(20) : $this->secret('Password (10+ characters)');

        $validator = Validator::make(compact('email', 'name', 'password'), [
            'email' => ['required', 'email'],
            'name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:10'],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => Hash::make($password), 'is_admin' => true],
        );

        $this->info("Administrator ready: {$user->email}");
        if ($this->option('generate')) {
            $this->warn("One-time password: {$password}");
            $this->line('Change this password immediately after signing in.');
        }

        return self::SUCCESS;
    }
}
