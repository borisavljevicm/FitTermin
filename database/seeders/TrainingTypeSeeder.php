<?php

namespace Database\Seeders;

use App\Models\TrainingType;
use Illuminate\Database\Seeder;

class TrainingTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'Joga', 'description' => 'Vežbe disanja, istezanja i ravnoteže. Pogodno za sve nivoe.'],
            ['name' => 'Pilates', 'description' => 'Jačanje dubokih mišića trupa i pravilno držanje tela.'],
            ['name' => 'HIIT', 'description' => 'Intervalni trening visokog intenziteta, 45 minuta.'],
            ['name' => 'Spinning', 'description' => 'Grupna vožnja sobnog bicikla uz muziku.'],
            ['name' => 'Funkcionalni trening', 'description' => 'Vežbe sa sopstvenom težinom i rekvizitima.'],
        ];

        foreach ($types as $type) {
            TrainingType::create($type);
        }
    }
}
