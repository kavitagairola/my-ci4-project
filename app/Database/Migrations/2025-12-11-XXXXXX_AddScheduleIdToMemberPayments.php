<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddScheduleIdToMemberPayments extends Migration
{
    public function up()
    {
        $fields = [
            'schedule_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'null' => true,
                'after' => 'member_id'
            ]
        ];
        
        $this->forge->addColumn('member_payments', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('member_payments', 'schedule_id');
    }
}