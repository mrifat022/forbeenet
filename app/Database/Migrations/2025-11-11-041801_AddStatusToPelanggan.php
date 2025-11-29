<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusToPelanggan extends Migration
{
    public function up()
    {
        $fields = [
            'status' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
                'null' => false,
                'comment' => '1=Aktif, 0=Tidak Aktif'
            ],
        ];

        $this->forge->addColumn('pelanggan', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('pelanggan', 'status');
    }
}
