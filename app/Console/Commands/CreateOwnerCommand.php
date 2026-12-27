<?php

namespace App\Console\Commands;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class CreateOwnerCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'shovon:create-owner
                            {--name= : Owner full name}
                            {--email= : Owner email address}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create the single owner account (one-time setup command)';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        if (User::query()->exists()) {
            $this->error('An owner account already exists. Refusing to create another account.');

            return self::FAILURE;
        }

        $name = (string) ($this->option('name') ?: $this->ask('Owner name', 'Johirul Islam Shovon'));
        $defaultEmail = config('shovon.owner_email');
        $email = (string) ($this->option('email') ?: ($defaultEmail ?: $this->ask('Owner email address')));

        $password = (string) $this->secret('Password (minimum 12 characters)');
        $passwordConfirmation = (string) $this->secret('Confirm password');

        $validator = Validator::make(
            [
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'password_confirmation' => $passwordConfirmation,
            ],
            [
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:12', Password::defaults(), 'confirmed'],
            ]
        );

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        $user = new User;
        $user->forceFill([
            'name' => trim($name),
            'email' => strtolower(trim($email)),
            'email_verified_at' => now(),
            'password' => Hash::make($password),
        ])->save();

        Role::findOrCreate(RoleName::Owner->value, 'web');
        $user->assignRole(RoleName::Owner->value);

        $this->info("Owner account created for {$user->email}.");
        $this->line('Sign in to access /control. Optional two-factor authentication and passkeys can be configured at /settings/security.');

        return self::SUCCESS;
    }
}
