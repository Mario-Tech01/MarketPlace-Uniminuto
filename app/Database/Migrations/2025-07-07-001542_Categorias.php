<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Categorias extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre' => ['type' => 'varchar', 'constraint' => 255, 'null' => false],
            'fecha_creacion' => ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('categorias', true);
    }

    public function down()
    {
        //
        $this->forge->dropTable('categorias', true);
    }
}
