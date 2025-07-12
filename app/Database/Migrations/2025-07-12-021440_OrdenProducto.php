<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OrdenProducto extends Migration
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
            'orden_id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true,
            ],
            'producto_id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true,
            ],
            'cantidad' => [
                'type' => 'int',
                'constraint' => 255,
            ],
            'precio' => [
                'type' => 'decimal',
                'constraint' => '12,2',
                'unsigned' => true,
                'null' => false,
            ],
            'precio_total' => [
                'type' => 'decimal',
                'constraint' => '12,2',
                'unsigned' => true,
                'null' => false,
            ],
            'fecha_creacion' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
            'fecha_actualizacion' => [
                'type' => 'DATETIME',
                'null' => false,
            ]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('orden_id', 'ordenes', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'CASCADE', 'CASCADE', 'fk_productoId');
        $this->forge->createTable('ordenProducto', true);
    }

    public function down()
    {
        $this->forge->dropTable('ordenProducto', true);
    }
}
