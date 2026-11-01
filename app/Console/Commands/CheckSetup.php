<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

class CheckSetup extends Command
{
    protected $signature = 'safezone:check';

    protected $description = 'Check that SafeZone is installed correctly (tables, columns, routes, folders)';

    public function handle(): int
    {
        $problems = 0;

        $this->info('SafeZone setup check');
        $this->line('App name: '.config('app.name').' | Timezone: '.config('app.timezone').' | Database: '.config('database.default'));
        $this->newLine();

        // 1) Database tables and columns
        $required = [
            'users' => ['area_id', 'phone', 'blood_group', 'bio', 'is_donor', 'is_admin', 'admin_username'],
            'areas' => ['name'],
            'posts' => ['image_path'],
            'groups' => [],
            'group_user' => [],
            'group_posts' => ['image_path'],
            'friendships' => [],
            'messages' => ['image_path'],
            'rides' => ['car_photo'],
            'ride_requests' => [],
            'job_listings' => [],
            'listings' => ['image_path'],
            'blood_requests' => [],
            'emergency_contacts' => [],
            'complaints' => [],
        ];

        $missingDb = false;

        foreach ($required as $table => $columns) {
            if (! Schema::hasTable($table)) {
                $this->error("Missing table: {$table}");
                $problems++;
                $missingDb = true;

                continue;
            }

            foreach ($columns as $column) {
                if (! Schema::hasColumn($table, $column)) {
                    $this->error("Missing column: {$table}.{$column}");
                    $problems++;
                    $missingDb = true;
                }
            }
        }

        if ($missingDb) {
            $this->warn('Fix: run   php artisan migrate');
        } else {
            $this->line('Database tables and columns: OK');
        }

        // 2) Routes (detects files that were not copied or a stale route cache)
        $routes = ['dashboard', 'groups.index', 'people.index', 'messages.index', 'messages.image', 'rides.index',
            'jobs.index', 'market.index', 'blood.index', 'emergency.index', 'media.show',
            'complaints.index', 'admin.login', 'admin.dashboard'];
        $missingRoutes = array_filter($routes, fn ($name) => ! Route::has($name));

        foreach ($missingRoutes as $name) {
            $this->error("Missing route: {$name}");
            $problems++;
        }

        if ($missingRoutes) {
            $this->warn('Fix: copy the newest zip (routes/web.php) into the project, then run   php artisan optimize:clear');
        } else {
            $this->line('Routes: OK');
        }

        // 3) Folders the app writes to
        foreach (['storage/app', 'storage/app/public', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $dir) {
            $path = base_path($dir);

            if (! is_dir($path)) {
                @mkdir($path, 0775, true);
            }

            if (! is_dir($path) || ! is_writable($path)) {
                $this->error("Folder not writable: {$dir}");
                $problems++;
            }
        }

        if (config('database.default') === 'sqlite') {
            $file = config('database.connections.sqlite.database');

            if (! $file || ! is_file($file)) {
                $this->error('SQLite file not found: '.($file ?: '(not set)'));
                $problems++;
            }
        }

        // 4) Data
        if (! $missingDb) {
            $this->line('Areas in database: '.\App\Models\Area::count());
            $this->line('Admin accounts: '.User::where('is_admin', true)->count());

            if (\App\Models\Area::count() === 0) {
                $this->warn('No areas yet. Run   php artisan db:seed   so people can register.');
            }

            if (User::where('is_admin', true)->count() === 0) {
                $this->warn('No admin account yet. Run   php artisan safezone:make-admin');
            }
        }

        $this->newLine();

        if ($problems === 0) {
            $this->info('Everything looks fine.');

            return self::SUCCESS;
        }

        $this->error("{$problems} problem(s) found. See the Fix lines above.");

        return self::FAILURE;
    }
}
