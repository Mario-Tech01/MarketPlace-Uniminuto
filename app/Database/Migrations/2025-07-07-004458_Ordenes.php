<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Ordenes extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'usuario_id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => false],
            'ciudad' => ['type' => 'varchar', 'constraint' => 255, 'null' => false],
            'direccion' => ['type' => 'varchar', 'constraint' => 255, 'null' => false],
            'telefono' => ['type' => 'varchar', 'constraint' => 20, 'null' => false],
            'descripcion' => ['type' => 'text', 'null' => true],
            'total_orden' => ['type' => 'double', 'null' => false],
            'fecha_creacion' => ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', 'CASCADE', 'CASCADE', 'fk_ordenes_usuarios');
        $this->forge->createTable('ordenes', true);
    }

    public function down()
    {
        //
        $this->forge->dropTable('ordenes', true);
    }
}
