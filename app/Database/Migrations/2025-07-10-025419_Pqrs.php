<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pqrs extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'usuario_id' => ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => false],
            'tipo' => ['type' => 'enum', 'constraint' => ['peticion', 'queja', 'reclamo', 'sugerencia'], 'default' => 'peticion'],
            'descripcion' => ['type' => 'text', 'null' => false],
            'estado' => ['type' => 'enum', 'constraint' => ['pendiente', 'en_proceso', 'resuelto'], 'default' => 'pendiente'],
            'fecha_creacion' => ['type' => 'timestamp', 'null' => true],
            'fecha_modificacion' => ['type' => 'timestamp', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id', 'CASCADE', 'CASCADE', 'fk_pqrs_usuarios');
        $this->forge->createTable('pqrs', true);
    }

    public function down()
    {
        //
        $this->forge->dropTable('pqrs', true);
    }
}
