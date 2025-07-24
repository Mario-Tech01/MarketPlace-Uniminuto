<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Roles extends Migration
{
   public function up()
    {
        //
        $this->forge->addField([
            'id' =>                 ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre' =>             ['type' => 'varchar', 'constraint' => 100, 'null' => true],
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles', true);
    }
 
    public function down()
    {
        //
        $this->forge->dropTable('roles', true);
    }
}
