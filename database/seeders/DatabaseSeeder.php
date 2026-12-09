<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuario administrador de ejemplo (cámbialo en producción)
        User::updateOrCreate(
            ['email' => 'admin@demo.com'],
            ['name' => 'Administrador', 'password' => 'admin123'],
        );

        $this->call(DemoSeeder::class);
    }
}
