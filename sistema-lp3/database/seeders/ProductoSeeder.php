<?php

namespace Database\Seeders;

use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    /**
     * Registra productos artesanales iniciales en el catalogo.
     */
    public function run(): void
    {
        $productos = [
            [
                'nombre' => 'Poncho de Lana de Alpaca',
                'categoria' => 'Textiles',
                'descripcion' => 'Poncho tradicional elaborado con lana fina de alpaca, resistente al frio y con tintes naturales.',
                'precio' => 130.00,
                'stock' => 15,
                'origen' => 'Huanuco',
            ],
            [
                'nombre' => 'Torito de Pucara en Ceramica',
                'categoria' => 'Ceramica',
                'descripcion' => 'Pieza decorativa de ceramica pintada a mano que simboliza proteccion y prosperidad.',
                'precio' => 45.00,
                'stock' => 20,
                'origen' => 'Puno',
            ],
            [
                'nombre' => 'Retablo Ayacuchano Tradicional',
                'categoria' => 'Arte Tradicional',
                'descripcion' => 'Caja de madera con figuras modeladas en pasta que representan costumbres andinas.',
                'precio' => 95.00,
                'stock' => 8,
                'origen' => 'Ayacucho',
            ],
            [
                'nombre' => 'Manta Etnica Bordada a Mano',
                'categoria' => 'Textiles',
                'descripcion' => 'Manta con disenos geometricos tradicionales hecha en telar de cintura.',
                'precio' => 85.00,
                'stock' => 12,
                'origen' => 'Cusco',
            ],
            [
                'nombre' => 'Mate Burilado Decorativo',
                'categoria' => 'Tallado',
                'descripcion' => 'Calabaza seca grabada a mano con escenas costumbristas peruanas.',
                'precio' => 35.00,
                'stock' => 25,
                'origen' => 'Junin',
            ],
            [
                'nombre' => 'Chullo Andino Tejido',
                'categoria' => 'Textiles',
                'descripcion' => 'Gorro tradicional con orejeras tejido en punto fino con motivos andinos.',
                'precio' => 28.00,
                'stock' => 30,
                'origen' => 'Huancavelica',
            ],
        ];

        foreach ($productos as $prod) {
            Producto::create($prod);
        }
    }
}

