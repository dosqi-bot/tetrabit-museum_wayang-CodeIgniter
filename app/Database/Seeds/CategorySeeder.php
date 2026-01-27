<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Wayang'],
            ['name' => 'Topeng'],
            ['name' => 'Koleksi Mancanegara'],
        ];

        $this->db->table('category')->insertBatch($data);
    }
}
