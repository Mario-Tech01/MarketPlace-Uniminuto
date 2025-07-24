<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pqrs extends Migration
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
            'tipo' => [
                'type' => 'enum',
                'constraint' => ['Peticion', 'Queja', 'Reclamo', 'Sugerencia'],
                'default' => 'Peticion',
            ],
            'descripcion' => [
                'type' => 'text',
                'null' => true,
            ],
            'estado' => [
                'type' => 'enum',
                'constraint' => ["Abierto", "En proceso", "Cerrado"],
                'default' => 'Abierto',
                'null' => false,
            ],
            'fecha_creacion' => [
                'type' => 'timestamp',
                'null' => false,
            ],
            'fecha_actualizacion' =>[
                'type' => 'timestamp',
                'null' => false,
            ]
        ]);
            $this->forge->addKey('id', true);
            $this->forge->addForeignKey('u_id', 'usuarios', 'u_id', 'CASCADE', 'CASCADE', 'fk_pqrsUId');
            $this->forge->createTable('pqrs', true);
    }

    public function down()
    {
        $this->forge->dropTable('pqrs', true);
    }
}
