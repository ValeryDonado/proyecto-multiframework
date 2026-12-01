<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Categoria::create(['nombre'=>'Suculentas', 'Descripcion'=>'Plantas que almacenan agua y requieren poco riego']);
        \App\Models\Categoria::create(['nombre'=>'Helechos', 'Descripcion'=>'Plantas de sombra que prefieren ambientes humedos']);
        \App\Models\Categoria::create(['nombre'=>'Palmas', 'Descripcion'=>'Plantas de hojas grandes para decorar espacios']);
        \App\Models\Categoria::create(['nombre'=>'Trepadoras', 'Descripcion'=>'Plantas colgantes o enredaderas']);
        \App\Models\Categoria::create(['nombre'=>'De interior', 'Descripcion'=>'Plantas para espacios cerrados']);
        \App\Models\Categoria::create(['nombre'=>'De exterior', 'Descripcion'=>'Plantas para jardines y terrazas']);

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
