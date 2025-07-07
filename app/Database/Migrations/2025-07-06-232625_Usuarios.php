<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Usuarios extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre_completo' => ['type' => 'varchar', 'constraint' => 100, 'null' => false],
            'correo' => ['type' => 'varchar', 'constraint' => 100, 'null' => false, 'unique' => true],
            'contraseña' => ['type' => 'varchar', 'constraint' => 255, 'null' => false],
            'rol_id' => ['type' => 'int', 'constraint' => 11, 'unsigned' => true, 'null' => false],
            'numero_telefono' => ['type' => 'varchar', 'constraint' => 15, 'null' => true],
            'fecha_nacimiento' => ['type' => 'date', 'null' => true],
            'estado' => ['type' => 'boolean', 'default' => true],
            'fecha_creacion' => ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('usuarios', true);
    }

    public function down()
    {
        //
        $this->forge->dropTable('usuarios', true);
    }
}
