<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;

class AddSlotsToProductGroups extends Migration
{
    public function up()
    {
        $fields = [
            'total_slots' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 100,
                'null' => false,
                'after' => 'maturity_date'
            ],
            'filled_slots' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'null' => false,
                'after' => 'total_slots'
            ]
        ];
        
        $this->forge->addColumn('product_groups', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('product_groups', ['total_slots', 'filled_slots']);
    }
}