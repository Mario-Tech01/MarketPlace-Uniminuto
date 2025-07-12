<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Productos extends Migration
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
                'constraint' => 100,
                'null' => false,
            ],
            'descripcion' => [
                'type' => 'text',
                'null' => true,
            ],
            'precio_venta' => [
                'type' => 'decimal',
                'constraint' => '12,2',
                'unsigned' => true,
                'null' => false,
            ],
            'categoria_id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true,
            ],
            'u_id' => [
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
        $this->forge->addForeignKey('u_id', 'usuarios', 'u_id', 'CASCADE', 'CASCADE', 'fk_Uproducts');
        $this->forge->addForeignKey('categoria_id', 'categorias', 'id', 'CASCADE', 'CASCADE', 'fk_PCategies');
        $this->forge->createTable('productos', true);
    }

    public function down()
    {
        $this->forge->dropTable('productos', true);
    }
}
