<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            ['name' => 'Administrador Universal', 'email' => 'admin@devioz.pe', 'phone' => '987654321', 'role' => 'admin', 'status' => 'activo'],
            ['name' => 'Carlos Vendedor', 'email' => 'vendedor@devioz.pe', 'phone' => '987654322', 'role' => 'vendedor', 'status' => 'activo'],
            ['name' => 'Juan Repartidor', 'email' => 'repartidor@devioz.pe', 'phone' => '987654323', 'role' => 'repartidor', 'status' => 'activo'],
            ['name' => 'María García', 'email' => 'cliente@devioz.pe', 'phone' => '987654324', 'role' => 'cliente', 'status' => 'activo'],
            ['name' => 'Pedro López', 'email' => 'pedro@example.com', 'phone' => '987654325', 'role' => 'cliente', 'status' => 'activo'],
        ];

        foreach ($users as $userData) {
            User::create([
                ...$userData,
                'password'           => Hash::make('Password1'),
                'email_verified_at'  => now(),
            ]);
        }

        $this->command->info('✅ Usuarios creados:');
        $this->command->table(['Email', 'Contraseña', 'Rol'], [
            ['admin@devioz.pe', 'Password1', 'admin'],
            ['vendedor@devioz.pe', 'Password1', 'vendedor'],
            ['repartidor@devioz.pe', 'Password1', 'repartidor'],
            ['cliente@devioz.pe', 'Password1', 'cliente'],
        ]);
    }
}
