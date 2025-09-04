<?php

namespace App\Controllers\ValoracionProducto;

use App\Controllers\BaseController;
use App\Models\ValoracionProducto\ValoracionProductoModel;
use CodeIgniter\HTTP\ResponseInterface;

class ValoracionProductoController extends BaseController
{   
    // Instancia del modelo de valoraciones de productos
    private $valoracionProductoModel;

    // Instancia de la base de datos
    protected $db;

    // Constructor para cargar el modelo de valoraciones de productos
    public function __construct()
    {
        $this->valoracionProductoModel = new ValoracionProductoModel();
        $this->db = \Config\Database::connect();
   
    }


    public function index()
    {
        // Obtener todas las valoraciones de productos
        $valoracionProducto = $this->valoracionProductoModel->select('*')->findAll();
        $data = [
            'titulo' => 'Valoraciones de Productos',
            'descripcion' => 'Lista de valoraciones de productos',
            'valoracionProducto' => $valoracionProducto,
            'alerta' => session('alerta'),
            'mensaje' => session('mensaje'),
        ];
        
        return view('Valoraciones/ValoracionesDeProductosView', $data);
    }

    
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

        //ordenar por fecha de creación descendente
        $builder->orderBy('valoracion.fecha_creacion', 'DESC');

        return $builder
            ->get()
            ->getResultArray();
    }

    public function valoracionesConProductos()
    {
        $dataConDescripProductos = $this->obtenerValoracionesConProductos();
        $data = [
            'titulo' => 'Valoraciones de Productos',
            'descripcion' => 'Lista de valoraciones de productos con descripciones',
            'valoracionProducto' => $dataConDescripProductos,
        ];
        return view('Valoraciones/ValoracionesDeProductosView', $data);
    }

    public function valorarProducto($productoId)
    {
        // Lógica para valorar un producto
        $valoracionProducto = $this->obtenerValoracionesConProductos($productoId);
        $data = [
            'titulo' => 'Valorar Producto',
            'descripcion' => 'Formulario para valorar un producto',
            'productoDatos' => ['producto_id' => $productoId, 
                                'producto_nombre' => $valoracionProducto[0]['producto_nombre'] ?? ''],
            'valoracionProducto' => $valoracionProducto,
        ];
        return view('Valoraciones/valorarProductoForm', $data);
    }

    public function registrarValoracion($productoId)
    {
        // Validar los datos del formulario
        $validation = \Config\Services::validation();
        $validation->setRules([
            'valoracion_descripcion' => 'required|min_length[3]',
            'valoracion_valor' => 'required|integer|greater_than[0]|less_than[6]',
        ]);
        // Si la validación falla, redirigir de vuelta con errores
        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        //el campo 'descripcion' no existe en la tabla 'producto_valoracion',
        //por lo que se debe registrar la valoración del producto en la tabla 'valoracion'
        //y luego relacionar la valoración con el producto en la tabla 'producto_valoracion
        //Se debe usar el modelo ValoracionesModel para registrar la valoración
        $valoracionesModel = new \App\Models\Valoraciones\ValoracionesModel();
        $valoracionData = [
            'descripcion' => $this->request->getPost('valoracion_descripcion'),
            'valor' => $this->request->getPost('valoracion_valor'),
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'fecha_modificacion' => date('Y-m-d H:i:s')];
        if( $valoracionId = $valoracionesModel->insert($valoracionData)){
            //aqui es para obtener el ID de la valoración recién insertada
            //y luego registrar la relación entre la valoración y el producto
            $valoracionId = $valoracionesModel->insertID();
        };
        if (!$valoracionId) {
            return redirect()
                ->back()
                ->withInput()
                ->with('mensaje', 'Error al registrar la valoración.')
                ->with('alerta', 'danger');
        }

        // Registrar la valoración del producto en la tabla 'producto_valoracion'
        // Asegúrate de que los campos 'valoracion_id' y 'producto_id' existen en la tabla 'producto_valoracion'
        // y que los valores son correctos
        $valoracionProductoModel = new ValoracionProductoModel();
        $valoracionProductoData = [
            'producto_id' => $productoId,
            'valoracion_id' => $valoracionId,
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'fecha_modificacion' => date('Y-m-d H:i:s')
        ];

        if ($valoracionProductoId = $valoracionProductoModel->insert($valoracionProductoData)) {
            return redirect()
                ->to('productos')
                ->with('mensaje', 'Valoración registrada correctamente.')
                ->with('alerta', 'success');
        } else {
            return redirect()
                ->back()
                ->withInput()
                ->with('mensaje', 'Error al registrar la valoración.')
                ->with('alerta', 'danger');
        }
    }

    // Método para mostrar el formulario de edición de una valoración de producto
    public function editarValoracionProducto($valoracionProductoId)
    {
        // Lógica para mostrar el formulario de edición de una valoración de producto
        $valoracionProducto = $this->valoracionProductoModel->find($valoracionProductoId);
        if (!$valoracionProducto) {
            return redirect()
                ->to('valoraciones-productos')
                ->with('mensaje', 'Valoración de producto no encontrada.')
                ->with('alerta', 'danger');
        }

        // Obtener la valoración asociada
        $valoracionesModel = new \App\Models\Valoraciones\ValoracionesModel();
        $valoracion = $valoracionesModel->find($valoracionProducto['valoracion_id']);

        $data = [
            'titulo' => 'Editar Valoración de Producto',
            'descripcion' => 'Formulario para editar una valoración de producto',
            'valoracionProducto' => $valoracionProducto,
            'valoracion' => $valoracion,
        ];
        return view('Valoraciones/ValoracionProductoEditForm', $data);
    }
}
