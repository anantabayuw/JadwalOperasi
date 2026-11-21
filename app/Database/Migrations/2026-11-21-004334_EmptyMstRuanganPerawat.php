<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EmptyMstRuanganPerawat extends Migration
{
    public function up()
    {
        //
        $this->db->table('mst_ruanganperawat')->truncate();
    }

    public function down()
    {
        //
    }
}
