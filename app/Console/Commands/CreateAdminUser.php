<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('pos:create-admin {email} {name}')]
#[Description('Create or promote an administrator account')]
class CreateAdminUser extends Command
{
    public function handle(): int
    {
        $email = strtolower(trim((string) $this->argument('email')));
        $name = trim((string) $this->argument('name'));

        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || $name === '') {
            $this->error('Provide a valid email address and a non-empty name.');

            return self::FAILURE;
        }

        $user = User::query()->where('email', $email)->first();
        if ($user !== null && ! $this->confirm('This account will be promoted to admin and its password replaced. Continue?', false)) {
            $this->info('No changes were made.');

            return self::SUCCESS;
        }

        $password = (string) $this->secret('Enter an admin password (minimum 10 characters)');
        $confirmation = (string) $this->secret('Confirm the admin password');

        if (mb_strlen($password) < 10 || ! hash_equals($password, $confirmation)) {
            $this->error('The password must be at least 10 characters and both entries must match.');

            return self::FAILURE;
        }

        $user ??= new User();
        $user->fill([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'role' => 'admin',
            'is_active' => true,
        ]);
        $user->save();

        $this->info("Administrator account ready for {$email}.");

        return self::SUCCESS;
    }
}
