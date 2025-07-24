<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

<<<<<<< HEAD
class Valoracion extends Migration
{
    public function up()
    {
        //
        $this->forge->addField([
            'id' => ['type' => 'int' , 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'descripcion' => ['type' => 'text', 'null' => true],
            'valor' => ['type' => 'enum', 'constraint' => ['1', '2', '3', '4', '5'], 'default' => '1'],
            'fecha_creacion' => ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('valoracion', true);
=======
class Valoracion extends Migration // Migración # 1 Tabla Valoracion
{
    public function up()
    {
        // creación de la tabla valoracion
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'descripcion' =>        ['type' => 'text', 'null' => true],
            'valor' =>              ['type' => 'enum', 'constraint' => ['1', '2', '3', '4', '5'], 'default' => '1'],
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true]
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('valoracion', true);
>>>>>>> c4df8ad68c5d1b3e53a5760c304e361f2276d020
    }

    public function down()
    {
<<<<<<< HEAD
        //
=======
        //  eliminación de la tabla valoracion
>>>>>>> c4df8ad68c5d1b3e53a5760c304e361f2276d020
        $this->forge->dropTable('valoracion', true);
    }
}
