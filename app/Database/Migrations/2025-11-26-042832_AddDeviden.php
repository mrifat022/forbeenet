<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Deviden extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'deviden_id' => [
                'type'           => 'BIGINT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_investor'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'no_mou'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'nominal_invest'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'status'       => [
                'type'           => 'TINYINT',
                'constraint'     => '1',
            ],
            'created_at' => [
                'type'          => 'DATETIME',
                'null'          => TRUE
            ],
            'updated_at' => [
                'type'          => 'DATETIME',
                'null'          => TRUE
            ],

        ]);
        $this->forge->addKey('deviden_id', true);
        $this->forge->createTable('deviden');
    }

    //--------------------------------------------------------------------

    public function down()
    {
        $this->forge->dropTable('deviden');
    }
}
