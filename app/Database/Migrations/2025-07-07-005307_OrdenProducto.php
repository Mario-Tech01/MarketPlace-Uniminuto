<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OrdenProducto extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'orden_id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => false],
            'producto_id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => false],
            'cantidad' => ['type' => 'int', 'constraint' => 11, 'null' => false],
            'precio' => ['type' => 'float', 'constraint' => '10,2', 'null' => false],
            'precio_total' => ['type' => 'float', 'constraint' => '10,2', 'null' => false],
            'fecha_creacion' => ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('orden_producto', true);
    }

    public function down()
    {
        //
        $this->forge->dropTable('orden_producto', true);
    }
}
