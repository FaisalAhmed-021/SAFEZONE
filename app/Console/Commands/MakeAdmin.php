<?php

namespace App\Console\Commands;

use App\Models\Area;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class MakeAdmin extends Command
{
    protected $signature = 'safezone:make-admin
                            {--username= : Admin name used on /admin/login}
                            {--name= : Display name}
                            {--email= : Admin email}
                            {--password= : Admin password (min 10 characters)}';

    protected $description = 'Create or update the SafeZone admin account (admin name + password)';

    public function handle(): int
    {
        $nonInteractive = $this->option('username') && $this->option('email') && $this->option('password');

        if ($nonInteractive) {
            $username = trim((string) $this->option('username'));
            $displayName = trim((string) ($this->option('name') ?: $username));
            $email = trim((string) $this->option('email'));
            $password = (string) $this->option('password');
            $confirm = $password;
        } else {
            $this->info('SafeZone admin setup');
            $this->line('Choose the admin name and password you will use on the admin login page (/admin/login).');
            $this->newLine();

            $username = trim((string) $this->ask('Admin name (letters, numbers, . _ - only)'));
            $displayName = trim((string) $this->ask('Display name', $username));
            $email = trim((string) $this->ask('Admin email'));
            $password = (string) $this->secret('Admin password (at least 10 characters)');
            $confirm = (string) $this->secret('Type the password again');
        }

        if ($password !== $confirm) {
            $this->error('The two passwords do not match. Nothing was changed.');

            return self::FAILURE;
        }

        $validator = Validator::make(
            ['admin_username' => $username, 'name' => $displayName, 'email' => $email, 'password' => $password],
            [
                'admin_username' => ['required', 'string', 'min:3', 'max:50', 'regex:/^[A-Za-z0-9._-]+$/'],
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:10'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        $existing = User::where('admin_username', $username)->first()
            ?? User::where('email', $email)->first();

        if ($existing) {
            $clash = User::where('id', '!=', $existing->id)
                ->where(function ($q) use ($username, $email) {
                    $q->where('admin_username', $username)->orWhere('email', $email);
                })->exists();

            if ($clash) {
                $this->error('That admin name or email already belongs to a different account.');

                return self::FAILURE;
            }
        }

        $user = $existing ?? new User();

        $user->forceFill([
            'name' => $displayName,
            'email' => $email,
            'password' => $password,
            'admin_username' => $username,
            'is_admin' => true,
        ]);

        if (! $user->area_id) {
            $user->area_id = Area::orderBy('id')->value('id');
        }

        $user->save();

        $this->newLine();
        $this->info($existing ? 'Existing account updated and made admin.' : 'Admin account created.');
        $this->line("Admin login page: /admin/login   (admin name: {$username})");

        return self::SUCCESS;
    }
}
