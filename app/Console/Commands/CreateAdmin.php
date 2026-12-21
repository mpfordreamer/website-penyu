<?php

namespace App\Console\Commands;

use App\Models\Admin;
use Illuminate\Console\Command;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create {username}';

    protected $description = 'Create the single administrator using a hidden password prompt';

    public function handle(): int
    {
        $username = strtolower(trim((string) $this->argument('username')));
        if (! preg_match('/\A[a-z0-9_]{3,64}\z/', $username) || Admin::exists()) {
            $this->error('Username tidak valid atau akun admin sudah tersedia.');

            return self::FAILURE;
        }
        $password = $this->secret('Password admin');
        if (! is_string($password) || strlen($password) < 12) {
            $this->error('Password harus mempunyai minimal 12 karakter.');

            return self::FAILURE;
        }
        Admin::create(['username' => $username, 'password' => $password]);
        $this->info('Akun admin dibuat.');

        return self::SUCCESS;
    }
}
