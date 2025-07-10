<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Valoracion extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'int',
                'constraint' => 255,
                'unsigned' => true, //No acepta valores negativos
                'auto_increment' => true
            ],
            'descripcion' => [
                'type' => 'text',
                'null' => true
            ],
            'valor' => [
                'type' => 'enum',
                'constraint' => ['1', '2', '3', '4', '5'],
                'default' => '1'
            ],
            'fecha_creacion' => [
                'type' => 'datetime',
                'null' => true
            ],
            'fecha_modificacion' => [
                'type' => 'datetime',
                'null' => true
            ]
        ]);

    $this->forge->addKey('id', true);
    $this->forge->createTable('valoracion', true);

    }

    public function down()
    {
        $this->forge->dropTable('Valoracion', true);
    }
}
