<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Ordenes extends Migration // Migración # 8 Tabla Ordenes
{
    public function up()
    {
        // creación de la tabla Ordenes
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'contraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'ciudad' =>             ['type' => 'varchar', 'constraint' => 100, 'null' => false],
            'direccion' =>          ['type' => 'varchar', 'constraint' => 255, 'null' => false],
            'telefono' =>           ['type' => 'varchar', 'constraint' => 20, 'null' => false],
            'descripcion' =>        ['type' => 'text', 'null' => true],
            'total_orden' =>        ['type' => 'float', 'constraint' => 20, 'null' => false],
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
            'usuario_id' =>         ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true], // llave foránea para relacionar con la tabla usuarios
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('ordenes', true);
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id'); // llave foránea para relacionar con la tabla usuarios
    }

    public function down()
    {
        // eliminación de la tabla ordenes
        $this->forge->dropTable('ordenes', true);
    }
}
