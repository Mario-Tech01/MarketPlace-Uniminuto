<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProductoValoracion extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'valoracion_id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => false],
            'producto_id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => false],
            'fecha_creacion' => ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('valoracion_id', 'valoracion', 'id', 'CASCADE', 'CASCADE', 'fk_producto_valoracion_valoraciones');
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'CASCADE', 'CASCADE', 'fk_producto_valoracion_productos');
        $this->forge->createTable('producto_valoracion', true);
    }

    public function down()
    {
        //
        $this->forge->dropTable('producto_valoracion', true);
    }
}
