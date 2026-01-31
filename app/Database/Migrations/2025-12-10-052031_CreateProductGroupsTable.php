<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateProductGroupsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'group_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'group_description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'product_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'months' => [
                'type'       => 'INT',
                'constraint' => 11,
                'null'       => true,
            ],
            'monthly_amount' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'maturity_value' => [
                'type'       => 'DECIMAL',
                'constraint' => '10,2',
                'null'       => true,
            ],
            'closing_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'maturity_date' => [
                'type' => 'DATE',
                'null' => true,
            ],
            'subadmin_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('subadmin_id', 'sub_admins', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('product_groups');
    }

    public function down()
    {
        $this->forge->dropTable('product_groups');
    }
}