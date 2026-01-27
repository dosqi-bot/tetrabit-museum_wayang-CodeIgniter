<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class OperationalHourSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'start_day' => 'Selasa',
            'end_day'   => 'Minggu',
            'time_open' => '09:00:00',
            'time_close'=> '15:00:00',
        ];

        $this->db->table('operational_hour')->insert($data);
    }
}
