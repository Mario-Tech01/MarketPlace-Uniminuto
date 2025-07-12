<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class categorias extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'nombre' => [
                'type' => 'varchar',
                'constraint' => 50,
            ],
            'fecha_creacion' => [
                'type' => 'datetime',
                'null' => false,
            ],
            'fecha_actualizacion' => [
                'type' => 'datetime',
                'null' => false,
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('categorias', true);
    }

    public function down()
    {
        $this->forge->dropTable('categorias', true);
    }
}
