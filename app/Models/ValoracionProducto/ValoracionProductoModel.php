<?php

namespace App\Models\ValoracionProducto;

use CodeIgniter\Model;

class ValoracionProductoModel extends Model
{
    protected $table            = 'producto_valoracion';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['id', 'valoracion_id', 'producto_id', 'fecha_creacion', 'fecha_modificacion'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];

    //funcion para obtener la descripcion de los productos desde la tabla de productos
    //Se realiza acá para mantener limpio el modelo vista controlador y mantener encapsulada la lógica

    public function obtenerValoracionesConProductos($productoId = null)
    {
        //Esta es la manera correcta de usar el Query Builder de CodeIgniter para obtener las valoraciones de productos con sus descripciones
        //Se utiliza el método select para especificar las columnas que se desean obtener
        //Se utiliza el método join para unir las tablas de valoraciones y productos
        //Se utiliza el método get para ejecutar la consulta y obtener los resultados
        //Se utiliza getResultArray() para obtener los resultados como un array asociativo
        //Se retorna el resultado de la consulta
        //Nota: Asegúrate de que las tablas y columnas existen en tu base de datos y que los nombres son correctos
        $builder = $this->db->table('producto_valoracion')
            ->select('producto_valoracion.*, productos.nombre as producto_nombre, valoracion.*, valoracion.descripcion as valoracion_descripcion')
            ->join  ('productos', 'productos.id = producto_valoracion.producto_id')
            ->join  ('valoracion','valoracion.id = producto_valoracion.valoracion_id');

        if ($productoId !== null) {
            $builder->where('producto_valoracion.producto_id', $productoId);
        }

        return $builder
            ->get()
            ->getResultArray();
       }
}
