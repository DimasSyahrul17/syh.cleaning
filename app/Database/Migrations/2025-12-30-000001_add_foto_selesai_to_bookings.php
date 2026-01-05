<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddFotoSelesaiToBookings extends Migration
{
    public function up()
    {
        $this->forge->addColumn('bookings', [
            'foto_selesai' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
                'after'      => 'foto_sepatu',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('bookings', 'foto_selesai');
    }
}
