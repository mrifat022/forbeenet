<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Tagihan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'tagihan_id' => [
                'type'           => 'BIGINT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_tagihan'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'provider'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'nominal'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'jatuh_tempo'       => [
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
        $this->forge->addKey('tagihan_id', true);
        $this->forge->createTable('tagihan');
    }

    //--------------------------------------------------------------------

    public function down()
    {
        $this->forge->dropTable('tagihan');
    }
}
