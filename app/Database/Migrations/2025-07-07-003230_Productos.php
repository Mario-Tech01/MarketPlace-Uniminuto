<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Productos extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre' => ['type' => 'varchar', 'constraint' => 255, 'null' => false],
            'descripcion' => ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'precio_venta' => ['type' => 'float', 'constraint' => '10,2', 'null' => false],
            'categoria_id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => false],
            'usuario_id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => false],
            'fecha_creacion' => ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('productos', true);
    }

    public function down()
    {
        //
        $this->forge->dropTable('productos', true);
    }
}
