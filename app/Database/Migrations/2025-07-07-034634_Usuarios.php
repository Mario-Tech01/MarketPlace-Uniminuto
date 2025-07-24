<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Usuarios extends Migration // Migración # 3 Tabla Usuarios
{
    public function up()
    {
        // creación de la tabla usuarios
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre' =>             ['type' => 'varchar', 'constraint' => 100, 'null' => false],

            'nombre_completo' =>    ['type' => 'varchar', 'constraint' => 255, 'null' => true], 
            'correo' =>             ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'contrasena' =>         ['type' => 'varchar', 'constraint' => 255, 'null' => true],
            'telefono' =>           ['type' => 'varchar', 'constraint' => 20, 'null' => true],
            'fecha_nacimiento' =>   ['type' => 'date', 'null' => true], // validar si lo dejamos en formato date o datetime
            'estado' =>             ['type' => 'enum', 'constraint' => ['activo', 'inactivo'], 'default' => 'activo'], // validar si lo dejamos en formato enum o boolean
            'fecha_creacion' =>     ['type' => 'datetime'],
            'fecha_modificacion' => ['type' => 'datetime'],
            'rol_id' =>             ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true] // llave foránea para relacionar con la tabla roles
        ]);
        $this->forge->addKey('id', true);
        //$this->forge->addForeignKey('rol_id', 'roles', 'id', 'CASCADE', 'SET NULL'); // llave foránea para relacionar con la tabla roles
        $this->forge->addForeignKey('rol_id','roles','id','CASCADE','CASCADE','fk_user_rol_id'); // elaboracion propia
        $this->forge->createTable('usuarios', true);
    }

    public function down()
    {
        // eliminación de la tabla usuarios
        $this->forge->dropTable('usuarios', true);
    }
}
