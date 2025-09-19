<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Productos extends Migration // Migración # 6 Tabla Productos
{
    public function up()
    {
        // creación de la tabla productos
        $this->forge->addField([
            'id' =>                 ['type' => 'int' , 'constraint' => 255, 'unsigned' => true, 'auto_increment' => true],
            'nombre' =>             ['type' => 'varchar', 'constraint' => 255,'null' => true], 
            'descripcion' =>        ['type' => 'text', 'null' => true],
            'precio_venta' =>       ['type' => 'float', 'null' => true], // precio del producto
            'imagen' =>             ['type' => 'varchar', 'constraint' => 255, 'null' => true], // ruta de la imagen del producto
            'fecha_creacion' =>     ['type' => 'datetime', 'null' => true],
            'fecha_modificacion' => ['type' => 'datetime', 'null' => true],
            'usuario_id' =>         ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true], // llave foránea para relacionar con la tabla usuarios
            'categoria_id' =>       ['type' => 'int', 'constraint' => 255, 'unsigned' => true, 'null' => true], // llave foránea para relacionar con la tabla categorias
            'estado' =>             ['type' => 'enum', 'constraint' => ['activo', 'inactivo'], 'default' => 'activo', 'null' => false], // estado del producto
        ]);
        $this->forge->addKey('id', true);
        //$this->forge->addForeignKey('usuario_id', 'usuarios', 'id', 'CASCADE', 'SET NULL');  
        $this->forge->addForeignKey('usuario_id', 'usuarios', 'id','CASCADE','CASCADE','fk_producto_user'); // llave foránea para relacionar con la tabla usuarios
        $this->forge->addForeignKey('categoria_id', 'categorias', 'id','CASCADE','CASCADE','fk_producto_categorias'); // llave foránea para relacionar con la tabla categorias
        $this->forge->createTable('productos', true);
    }

    public function down()
    {
        // eliminación de la tabla productos
        $this->forge->dropTable('productos', true);
    }
}
