<?php

namespace Database\Seeders;

use App\Models\Train;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Generator as Faker;

class TrainsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(Faker $faker): void
    {
        $stations = [
            'Roma Termini',
            'Milano Centrale',
            'Napoli Centrale',
            'Firenze SMN',
            'Torino Porta Nuova',
            'Bologna Centrale'
        ];

        for ($i = 0; $i < 200; $i++) {

            $newTrain = new Train();

            $newTrain->azienda = $faker->randomElement([
                'Trenitalia',
                'Italo',
                'Trenord',
                'Intercity',
                'Frecciarossa'
            ]);

            $departure = $faker->randomElement($stations);
            $arrival = $faker->randomElement($stations);

            while ($arrival === $departure) {
                $arrival = $faker->randomElement($stations);
            }

            $newTrain->stazione_di_partenza = $departure;
            $newTrain->stazione_di_arrivo = $arrival;

            $day = $faker->dateTimeBetween('first day of this month', 'last day of next month')
                         ->format('Y-m-d');

            $newTrain->giorno = $day;

            $departureTime = $faker->time('H:i:s');

            $arrivalTime = date(
                'H:i:s',
                strtotime($departureTime . ' +' . rand(1, 5) . ' hours')
            );

            $newTrain->orario_di_partenza = $departureTime;
            $newTrain->orario_di_arrvio = $arrivalTime;

            $newTrain->codice_treno = strtoupper($faker->bothify('??###'));

            $newTrain->numero_carrozze = $faker->numberBetween(4, 12);

            $newTrain->in_orario = $faker->boolean(80);
            $newTrain->cancellato = $faker->boolean(10);

            $newTrain->save();
        }
    }
}
