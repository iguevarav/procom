<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

class CreateUser extends Command
{
    protected $signature = 'procom:user {email} {--admin : Asignar permisos de administrador}';

    protected $description = 'Crear una cuenta o cambiar el rol de una cuenta existente desde la consola';

    public function handle(): int
    {
        $email = mb_strtolower(trim($this->argument('email')));
        $validator = Validator::make(['email' => $email], ['email' => 'required|email|max:255']);
        if ($validator->fails()) {
            $this->error($validator->errors()->first());

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();
        $role = $this->option('admin') ? User::ROLE_ADMIN : User::ROLE_OPERATOR;
        if ($user) {
            if (! $this->confirm("¿Asignar el rol {$role} a {$email}?")) {
                return self::FAILURE;
            }
        } else {
            $name = $this->ask('Nombre');
            $password = $this->secret('Contraseña (mínimo 12 caracteres)');
            $confirmation = $this->secret('Repetir contraseña');
            $validator = Validator::make([
                'name' => $name,
                'password' => $password,
                'password_confirmation' => $confirmation,
            ], ['name' => 'required|string|max:255', 'password' => 'required|string|min:12|confirmed']);
            if ($validator->fails()) {
                $this->error($validator->errors()->first());

                return self::FAILURE;
            }
            $user = new User(['name' => $name, 'email' => $email, 'password' => $password]);
        }

        $user->role = $role;
        $user->save();
        $this->info("Cuenta configurada con rol {$role}.");

        return self::SUCCESS;
    }
}
