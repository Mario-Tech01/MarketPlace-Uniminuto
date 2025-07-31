<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddDatosPruebaTablaProductos extends Migration
{
    public function up()
    {
        //insertar datos de prueba en la tabla productos
        $data = [ 'nombre' => 'Lapiz HB',
                  'descripcion' => 'UNIDAD DE LAPIZ HB MARCA PAJARITO',
                  'precio_venta' => 1000,
                  'categoria_id' => 1,
                  'u_id' => 1,
                  'fecha_creacion' => date('Y-m-d H:i:s'),
                  'fecha_actualizacion' => date('Y-m-d H:i:s')

        ];
        //Insertar un registro CON insert, para varios registros se usa insertBatch
        $this->db->table('productos')->insertBatch($data);
    }

    public function down()
    {
        //si se desea eliminar los datos de prueba, se puede hacer con delete
        $this->db->table('productos')->whereIn('nombre', 'Lapiz HB')->delete();
    }
}
