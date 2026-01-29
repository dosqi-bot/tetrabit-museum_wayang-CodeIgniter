<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class VisitorCategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Pelajar/Anak-anak'],
            ['name' => 'Dewasa'],
            ['name' => 'Wisatawan Mancanegara'],
        ];

        $this->db->table('visitor_category')->insertBatch($data);
    }
}
