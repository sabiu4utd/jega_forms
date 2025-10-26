<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateContactTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'user_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'kin_fname' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'kin_sname' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'kin_email' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
            ],
            'kin_phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
            ],
            'kin_address' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'kin_relationship' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'deleted_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('contacts');
    }

    public function down()
    {
        $this->forge->dropTable('contacts');
    }
} 