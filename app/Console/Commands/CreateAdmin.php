<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin {email : E-mail of the administrator}';

    protected $description = 'Create an administrator, or promote an existing user';

    public function handle(): int
    {
        $email = mb_strtolower($this->argument('email'));
        $user = User::firstWhere('email', $email);

        if ($user === null) {
            $data = [
                'email' => $email,
                'name' => $this->ask('Name'),
                'password' => $this->secret('Password'),
            ];

            $validator = Validator::make($data, [
                'email' => ['required', 'email', 'max:255'],
                'name' => ['required', 'string', 'max:255'],
                'password' => ['required', Password::defaults()],
            ]);

            if ($validator->fails()) {
                foreach ($validator->errors()->all() as $message) {
                    $this->error($message);
                }

                return self::FAILURE;
            }

            $user = new User($data);
        }

        $user->is_admin = true;
        $user->save();

        $this->info("{$email} is now an administrator.");

        return self::SUCCESS;
    }
}
