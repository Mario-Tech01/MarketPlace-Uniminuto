<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Pqrs extends Migration // Migración # 4 Tabla Pqrs
{
    public function up()
    {
        // creación de la tabla pqrs
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'tipo_pqr' =>           ['type' => 'enum', 'constraint' => ['queja', 'reclamo', 'sugerencia'], 'default' => 'queja'], // usado por sugerencia del IDE
            'descripcion' =>        ['type' => 'text', 'constraint' => 255, 'null' => true],
            'estado' =>             ['type' => 'enum', 'constraint' => ['pendiente', 'en_proceso', 'resuelto'], 'default' => 'pendiente'], // usado por sugerencia del IDE
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
            'usuario_id' =>         ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true] // llave foránea para relacionar con la tabla usuarios
        ]);
        $this->forge->addKey('id', true);
        //$this->forge->addForeignKey('usuario_id', 'usuario_id', 'id', 'CASCADE', 'SET NULL'); // llave foránea para relacionar con la tabla usuarios
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id','CASCADE','CASCADE','fk_user_pqrs'); // elaboracion propia
        $this->forge->createTable('pqrs', true);
    }

    public function down()
    {
        // eliminación de la tabla pqrs
        $this->forge->dropTable('pqrs', true);
    }
}
