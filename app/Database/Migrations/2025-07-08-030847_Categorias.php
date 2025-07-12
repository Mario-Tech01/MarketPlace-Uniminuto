<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Categorias extends Migration // Migración # 5 Tabla Categorias
{
    public function up()
    {
        // creación de la tabla categorias
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre' =>             ['type' => 'varchar', 'constraint' => 100, 'null' => false],
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('categorias', true);
    }

    public function down()
    {
        // eliminación de la tabla categorias
        $this->forge->dropTable('categorias', true);
    }
}
