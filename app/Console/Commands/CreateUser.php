<?php

namespace App\Console\Commands;

use App\Models\Section;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateUser extends Command
{
    protected $signature = 'user:create {email} {name} {--role=admin : admin or student} {--section= : required for student accounts, e.g. "BSIT 3-1"}';
    protected $description = 'Create an account. Admins can also create section accounts from the website.';

    public function handle(): int
    {
        $role = $this->option('role');
        if (! in_array($role, ['admin', 'student'], true)) {
            $this->error('Role must be admin or student.');
            return self::FAILURE;
        }
        if ($role === 'student' && ! $this->option('section')) {
            $this->error('Student accounts need --section="BSIT 3-1".');
            return self::FAILURE;
        }
        if (User::where('email', $this->argument('email'))->exists()) {
            $this->error('That email already has an account.');
            return self::FAILURE;
        }
        if ($role === 'student' && User::where('section', $this->option('section'))->exists()) {
            $this->error('That section already has an account.');
            return self::FAILURE;
        }
        $password = $this->secret('Password (min 8 characters)');
        if (strlen((string) $password) < 8) {
            $this->error('Password too short.');
            return self::FAILURE;
        }

        $user = new User(['name' => $this->argument('name'), 'email' => $this->argument('email'), 'password' => Hash::make($password)]);
        $user->role = $role;
        if ($role === 'student') {
            Section::firstOrCreate(['name' => $this->option('section')]);
            $user->section = $this->option('section');
        }
        $user->save();

        $this->info("Created {$role}: {$user->email}");
        return self::SUCCESS;
    }
}
