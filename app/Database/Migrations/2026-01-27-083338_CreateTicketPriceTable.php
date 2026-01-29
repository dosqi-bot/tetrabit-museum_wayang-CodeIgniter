<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTicketPriceTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'visitor_category_id' => [
                'type' => 'INT',
                'unsigned' => true,
            ],
            'start_day' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'end_day' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'price' => [
                'type' => 'INT',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey(
            'visitor_category_id',
            'visitor_category',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->forge->createTable('ticket_price');
    }

    public function down()
    {
        //
    }
}
