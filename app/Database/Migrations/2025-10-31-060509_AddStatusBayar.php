<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStatusBayar extends Migration
{
    public function up()
    {
        $this->forge->addColumn('pelanggan', [
            'status_bayar' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 0,
                'null' => false,
            ]
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('pelanggan', 'status_bayar');
    }
}
