<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('INITIAL_ADMIN_PASSWORD', 'Admin#2026');

        User::updateOrCreate(
            ['email' => env('INITIAL_ADMIN_EMAIL', 'admin@tienda.test')],
            [
                'name' => 'Administrador',
                'role' => User::ROLE_ADMIN,
                'password' => $password,
            ],
        );

        if ($password === 'Admin#2026') {
            $this->command?->warn('Se usó la contraseña de administrador por defecto. Cámbiala en .env (INITIAL_ADMIN_PASSWORD) o desde el perfil.');
        }
    }
}
