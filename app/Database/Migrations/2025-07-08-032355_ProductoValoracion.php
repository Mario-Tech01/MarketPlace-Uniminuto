<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ProductoValoracion extends Migration // Migración # 7 Tabla ProductoValoracion
{
    public function up()
    {
        // creación de la tabla productoValoracion
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
            'valoracion_id' =>      ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true], // llave foránea para relacionar con la tabla valoracion
            'producto_id' =>        ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true], // llave foránea para relacionar con la tabla productos
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('valoracion_id', 'valoracion', 'id','CASCADE','CASCADE','fk_productov_valoracion'); // llave foránea para relacionar con la tabla valoracion
        $this->forge->addForeignKey('producto_id', 'productos', 'id','CASCADE','CASCADE','fk_productov_productos'); // llave foránea para relacionar con la tabla productos
        $this->forge->createTable('productovaloracion', true);
    }

    public function down()
    {
        // eliminación de la tabla productoValoracion
        $this->forge->dropTable('productovaloracion', true);
    }
}
