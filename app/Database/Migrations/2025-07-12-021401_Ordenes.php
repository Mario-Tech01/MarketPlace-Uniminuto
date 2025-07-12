<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Ordenes extends Migration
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
            'u_id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true,
            ],
            'ciudad' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'direccion' => [
                'type' => 'varchar',
                'constraint' => 255,
            ],
            'telefono' => [
                'type' => 'varchar',
                'constraint' => 15,
            ],
            'descripcion' => [
                'type' => 'text',
                'null' => true,
            ],
            'total_orden' => [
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
        $this->forge->addForeignKey('u_id', 'usuarios', 'u_id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ordenes', true);
    }

    public function down()
    {
        $this->forge->dropTable('ordenes', true);
    }
}
