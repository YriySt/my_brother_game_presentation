<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

/**
 * The admin panel has no public sign-up, so accounts are created from the server's console.
 * The password is typed interactively and never appears in the repository, .env or shell history.
 */
class CreateAdmin extends Command
{
    protected $signature = 'admin:create
                            {--name= : Display name}
                            {--email= : Email used to sign in}';

    protected $description = 'Create an account for the admin panel';

    public function handle(): int
    {
        $data = [
            'name' => $this->option('name') ?: text('Name', default: 'Admin', required: true),
            'email' => $this->option('email') ?: text('Email', required: true),
            'password' => password('Password', required: true, hint: 'At least 12 characters.'),
            'password_confirmation' => password('Repeat password', required: true),
        ];

        $validator = Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->components->error($error);
            }

            return self::FAILURE;
        }

        User::create($validator->validated());

        $this->components->info("Admin [{$data['email']}] created. Sign in at ".route('admin.login'));

        return self::SUCCESS;
    }
}
