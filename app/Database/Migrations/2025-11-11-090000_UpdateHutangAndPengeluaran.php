<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateHutangAndPengeluaran extends Migration
{
    public function up()
    {
        // Add columns to hutang table
        $fields = [
            'total_hutang' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => false,
                'default'    => 0,
                'after'      => 'tenor'
            ],
            'sisa' => [
                'type'       => 'DECIMAL',
                'constraint' => '15,2',
                'null'       => false,
                'default'    => 0,
                'after'      => 'total_hutang'
            ],
        ];
        $this->forge->addColumn('hutang', $fields);

        // Add hutang_id column to pengeluaran table
        $pengeluaranFields = [
            'hutang_id' => [
                'type'       => 'BIGINT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'jenis_pengeluaran'
            ],
        ];
        $this->forge->addColumn('pengeluaran', $pengeluaranFields);

        // Update existing hutang data to calculate total_hutang and sisa
        $db = \Config\Database::connect();
        $db->query('UPDATE hutang SET total_hutang = angsuran * tenor, sisa = angsuran * tenor WHERE total_hutang = 0');
    }

    public function down()
    {
        // Remove columns from hutang table
        $this->forge->dropColumn('hutang', ['total_hutang', 'sisa']);

        // Remove hutang_id column from pengeluaran table
        $this->forge->dropColumn('pengeluaran', 'hutang_id');
    }
}
