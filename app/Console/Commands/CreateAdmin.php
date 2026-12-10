<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdmin extends Command
{
    protected $signature = 'admin:create';

    protected $description =
        'Create an authorized administrator account';

    public function handle(): int
    {
        $name = $this->ask(
            'Administrator name',
            'Administrator'
        );

        $email = $this->ask(
            'Administrator email'
        );

        $password = $this->secret(
            'Administrator password',
            false
        );

        $confirmation = $this->secret(
            'Confirm administrator password',
            false
        );

        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $confirmation,
        ], [
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:12',
                'max:72',
                'confirmed',
            ],
        ]);

        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        if (strlen($password) > 72) {
            $this->error(
                'The password must not exceed 72 bytes.'
            );

            return self::FAILURE;
        }

        $user = new User();

        $user->forceFill([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_admin' => true,
        ]);

        $user->save();

        $this->info(
            'Administrator account created successfully.'
        );

        return self::SUCCESS;
    }
}
