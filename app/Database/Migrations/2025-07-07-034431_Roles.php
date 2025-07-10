<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Roles extends Migration // Migración # 2 Tabla Roles
{
    public function up()
    {
        // creación de la tabla roles
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'contraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre' =>             ['type' => 'varchar', 'null' => true],
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles', true);
    }

    public function down()
    {
        // eliminación de la tabla roles
        $this->forge->dropTable('roles', true);
    }
}
