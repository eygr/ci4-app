<?php

namespace App\Database\Seeds;

use CodeIgniter\I18n\Time;
use CodeIgniter\Database\Seeder;

class OrangSeeder extends Seeder
{
    public function run()
    {

        for ($i = 0; $i < 50; $i++) {

            $faker = \Faker\Factory::create('id_ID'); // Nama orang luar


            $data = [
                'nama'       => $faker->name(),
                'alamat'     => $faker->address(),
                'created_at' => Time::createFromTimestamp($faker->unixTime()),
                // 'created_at' => Time::now(),
                'updated_at' => Time::now()
            ];

            $this->db->table('orang')->insert($data);
        }
    }
}
