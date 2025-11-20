<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddColumRoleUserTable extends Migration
{
    public function up()
    {
        $fields = [
            'role' => [
                'type' => 'ENUM',
                'constraint' => ['user', 'admin'],
                'default' => 'user',
                'null' => false,
                'after' => 'email', // letakkan kolom baru setelah kolom password
            ],
        ];
        $this->forge->addColumn('users', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('users', 'role');
    }
}
