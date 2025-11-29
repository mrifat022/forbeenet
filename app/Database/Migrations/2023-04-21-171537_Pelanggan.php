<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pelanggan extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'pelanggan_id' => [
                'type'           => 'BIGINT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'nama_pelanggan'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'id_paket' => [
                'type'           => 'BIGINT',
                'constraint'     => 11,
                'unsigned'       => true,
            ],
            'harga'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'ppoe'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'no_hp'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
            ],
            'periode_bayar'       => [
                'type'           => 'VARCHAR',
                'constraint'     => '100',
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
        $this->forge->addKey('pelanggan_id', true);
        $this->forge->addForeignKey('id_paket', 'paket', 'paket_id');
        $this->forge->createTable('pelanggan');
    }

    //--------------------------------------------------------------------

    public function down()
    {
        $this->forge->dropTable('pelanggan');
    }
}
