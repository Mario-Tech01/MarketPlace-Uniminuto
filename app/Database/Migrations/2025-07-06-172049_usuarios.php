<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class usuarios extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'u_id' => [
                'type' => 'int',
                'constraint'=> 255,
                'unsigned' => true,
                'auto_increment' => true
            ],
            'name' => [
                'type' => 'VARCHAR',
                'constraint' => 70,
            ],
            'correo' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => false,
            ],
            'contraseña' => [
                'type' => 'VARCHAR',
                'constraint' => 15,
                'null' => false,
            ],
            'rol_id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true,
            ],
            'num_telefono' => [
                'type' => 'VARCHAR',
                'constraint' => 15,
            ],
            'fecha_nacimiento' => [
                'type' => 'DATE',
            ],
            'estado' => [
                'type' => 'BOOLEAN',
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
            $this->forge->addKey('u_id', true);
            $this->forge->addForeignKey('rol_id', 'roles', 'id', 'CASCADE', 'CASCADE', 'fk_rolId');
            $this->forge->createTable('usuarios', true);
    }

    public function down()
    {
        $this->forge->dropTable('usuarios', true);
    }
}
