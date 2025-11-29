<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class ForbeeSeeder extends Seeder
{
    public function run()
    {
        $data = [
            'nama_pelanggan' => 'Wingko',
            'id_paket'    => '2',
            'harga'    => '100000',
            'ppoe'    => 'wingko/1090',
            'no_hp'    => '081222333444',
            'periode_bayar'    => 'Februari',
            'created_at'    => Time::now(),
            'updated_at'    => Time::now(),
        ];

        // Simple Queries
        // $this->db->query('INSERT INTO users (username, email) VALUES(:username:, :email:)', $data);

        // Using Query Builder
        $this->db->table('pelanggan')->insert($data);
    }
}
