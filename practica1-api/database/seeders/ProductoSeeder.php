<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Producto;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        Producto::create([
            'nombre' => 'Laptop Gamer',
            'descripcion' => 'Laptop con 16GB RAM y RTX 4060',
            'precio' => 15000.50,
            'stock' => 5
        ]);

        Producto::create([
            'nombre' => 'Impresora Multifuncional',
            'descripcion' => 'Impresora de tanque de tinta',
            'precio' => 3200.00,
            'stock' => 12
        ]);
    }
}