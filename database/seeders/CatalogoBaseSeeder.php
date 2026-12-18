<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Talle;
use App\Models\Largo;
use App\Models\Forma;
use Illuminate\Database\Seeder;

class CatalogoBaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['XS', 'S', 'M', 'L'] as $talle) {
            Talle::firstOrCreate(['nombre' => $talle]);
        }

        //ver como manejar eso a futuro: si es mejor como entidad o si es mejor con select normal sin cargarse desde la base de datos
        foreach (['2', '4', '6', '8'] as $largo) {
            Largo::firstOrCreate(['centimetros' => $largo]);
        }

        foreach (['Almond', 'Coffin', 'Stiletto', 'Square', 'Oval'] as $forma) {
            Forma::firstOrCreate(['nombre' => $forma]);
        }

        foreach (['Ombré', 'Baby boomer', 'Cat eye', 'Puntos', 'Animal print', 'Glitter', 'Francesas', 'Mármol', 'Otra'] as $categoria) {
            Categoria::firstOrCreate(['nombre' => $categoria]);
        }
    }
}
