<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateGroupMembersTable extends Migration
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
            'group_id' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'member_name' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'member_email' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'member_phone' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
            ],
            'member_address' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'status' => [
                'type'       => 'ENUM',
                'constraint' => ['Active', 'Inactive'],
                'default'    => 'Active',
            ],
            'added_by' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'comment'    => 'Area Manager ID who added this member',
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
        $this->forge->addForeignKey('group_id', 'product_groups', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('added_by', 'sub_admins', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('group_members');
    }

    public function down()
    {
        $this->forge->dropTable('group_members');
    }
}