<?php
namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin {email} {password} {--name=Admin}';
    protected $description = 'Create or update an admin user able to log in to /admin';

    public function handle(): int
    {
        $user = User::updateOrCreate(
            ['email' => $this->argument('email')],
            ['name' => $this->option('name'), 'password' => $this->argument('password'), 'is_admin' => true]
        );
        $this->info("Admin ready: {$user->email}");
        return self::SUCCESS;
    }
}
