<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dueno;
use App\Models\Mascota;
use App\Models\Consulta;
use App\Models\Veterinario;

class PruebaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Asegurar que haya al menos un veterinario y usar el usuario admin@gmail.com
        $user = \App\Models\User::where('email', 'admin@gmail.com')->first();
        
        if (!$user) {
            $user = \App\Models\User::firstOrCreate(
                ['email' => 'admin@gmail.com'],
                ['name' => 'admin', 'password' => bcrypt('password')]
            );
        }

        $veterinario = Veterinario::first();
        if (!$veterinario) {
            $veterinario = Veterinario::create([
                'nombre_completo' => 'Dr. Prueba Vet',
                'usuario_id' => $user->id
            ]);
        }

        // 2. Crear Dueño
        $dueno = Dueno::create([
            'nombre' => 'Juan',
            'apellidos' => 'Pérez',
            'telefono' => '555-1234',
            'direccion' => 'Calle Falsa 123',
            'correo' => 'juan.perez@example.com'
        ]);

        // 3. Crear Mascota
        $mascota = Mascota::create([
            'nombre' => 'Firulais',
            'especie' => 'Perro',
            'raza' => 'Mestizo',
            'fecha_nacimiento' => '2020-05-10',
            'dueno_id' => $dueno->id
        ]);

        // 4. Crear Consultas
        Consulta::create([
            'fecha_consulta' => now()->subDays(10),
            'peso' => 15.5,
            'talla' => 45.0,
            'motivo' => 'Vacunación',
            'diagnostico' => 'Saludable, se aplicó vacuna múltiple.',
            'mascota_id' => $mascota->id,
            'veterinario_id' => $veterinario->id
        ]);

        Consulta::create([
            'fecha_consulta' => now(),
            'peso' => 15.8,
            'talla' => 45.0,
            'motivo' => 'Revisión general',
            'diagnostico' => 'En buen estado general, sin observaciones.',
            'mascota_id' => $mascota->id,
            'veterinario_id' => $veterinario->id
        ]);
    }
}
