<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateVisitorCategoryTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('visitor_category');
    }

    public function down()
    {
        //
    }
}
