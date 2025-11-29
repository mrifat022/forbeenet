<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Hutang extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'hutang_id' => [
                'type'           => 'BIGINT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_hutang'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'penerimaan'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'angsuran'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'tenor'       => [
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
        $this->forge->addKey('hutang_id', true);
        $this->forge->createTable('hutang');
    }

    //--------------------------------------------------------------------

    public function down()
    {
        $this->forge->dropTable('hutang');
    }
}
