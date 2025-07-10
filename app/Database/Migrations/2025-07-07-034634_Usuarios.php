<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Usuarios extends Migration // Migración # 3 Tabla Usuarios
{
    public function up()
    {
        // creación de la tabla usuarios
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'contraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre_completo' =>    ['type' => 'varchar', 'null' => true], 
            'correo' =>             ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'contrasena' =>         ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'telefono' =>           ['type' => 'varchar', 'constraint' => 20],
            'fecha_nacimiento' =>   ['type' => 'date', 'null' => true], // validar si lo dejamos en formato date o datetime
            'estado' =>             ['type' => 'enum', 'constraint' => ['activo', 'inactivo'], 'default' => 'activo'], // validar si lo dejamos en formato enum o boolean
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
            'rol_id' =>             ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true] // llave foránea para relacionar con la tabla roles
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('usuarios', true);
        //$this->forge->addForeignKey('rol_id', 'roles', 'id', 'CASCADE', 'SET NULL'); // llave foránea para relacionar con la tabla roles
        $this->forge->addForeignKey('rol_id','roles','id'); // elaboracion propia
    }

    public function down()
    {
        // eliminación de la tabla usuarios
        $this->forge->dropTable('usuarios', true);
    }
}
