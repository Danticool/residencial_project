<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear usuario admin
        User::updateOrCreate(
            ['email' => 'admin@residencial.com'],
            [
                'name' => 'Administrador',
                'email' => 'admin@residencial.com',
                'password' => Hash::make('admin123456'),
                'role' => 'admin',
            ]
        );

        echo "✓ Usuario admin creado/actualizado exitosamente\n";
        echo "  Email: admin@residencial.com\n";
        echo "  Contraseña: admin123456\n";
    }
}
