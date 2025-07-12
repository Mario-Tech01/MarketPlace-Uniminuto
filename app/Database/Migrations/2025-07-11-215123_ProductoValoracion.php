<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProductoValoracion extends Migration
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
            'valoracion_id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true,
            ],
            'producto_id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true,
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
        $this->forge->addForeignKey('valoracion_id', 'valoracion', 'id', 'CASCADE', 'CASCADE', 'fk_Review');
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'CASCADE', 'CASCADE', 'fk_ProductId');
        $this->forge->createTable('productovaloracion', true);
    }

    public function down()
    {
        $this->forge->dropTable('productovaloracion', true);
    }
}
