<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateOperationalHourTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'start_day' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'end_day' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'time_open' => [
                'type' => 'TIME',
            ],
            'time_close' => [
                'type' => 'TIME',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->createTable('operational_hour');
    }

    public function down()
    {
        //
    }
}
