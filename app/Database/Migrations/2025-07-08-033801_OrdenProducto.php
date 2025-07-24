<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OrdenProducto extends Migration  // Migración # 9 Tabla OrdenProducto
{
     public function up()
    {
        // creación de la tabla OrdenProducto
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'cantidad' =>           ['type' => 'int', 'constraint' => 11, 'null' => false],
            'precio' =>             ['type' => 'float', 'constraint' => 20, 'null' => false],
            'precio_total' =>       ['type' => 'float', 'constraint' => 20, 'null' => false],
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
            'orden_id' =>           ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true], // llave foránea para relacionar con la tabla ordenes
            'producto_id' =>        ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true], // llave foránea para relacionar con la tabla productos
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('orden_id', 'ordenes', 'id', 'CASCADE','CASCADE','fk_ordenproducto_ordenes'); // llave foránea para relacionar con la tabla ordenes
        $this->forge->addForeignKey('producto_id', 'productos', 'id', 'CASCADE','CASCADE','fk_ordenproducto_productos'); // llave foránea para relacionar con la tabla productos
        $this->forge->createTable('ordenProducto', true);
    }

    public function down()
    {
        // eliminación de la tabla ordenProducto
        $this->forge->dropTable('ordenProducto', true);
    }
}
