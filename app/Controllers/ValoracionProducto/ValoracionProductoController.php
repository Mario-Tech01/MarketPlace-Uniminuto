<?php

namespace App\Controllers\ValoracionProducto;

use App\Controllers\BaseController;
use App\Models\ValoracionProducto\ValoracionProductoModel;
use CodeIgniter\HTTP\ResponseInterface;

class ValoracionProductoController extends BaseController
{   
    // Instancia del modelo de valoraciones de productos
    private $valoracionProductoModel;

    // Constructor para cargar el modelo de valoraciones de productos
    public function __construct()
    {
        $this->valoracionProductoModel = new ValoracionProductoModel();
    }
    public function index()
    {
        // Obtener todas las valoraciones de productos
        $valoracionProducto = $this->valoracionProductoModel->select('*')->findAll();
        $data = [
            'titulo' => 'Valoraciones de Productos',
            'descripcion' => 'Lista de valoraciones de productos',
            'valoracionProducto' => $valoracionProducto,
        ];
        
        return view('Valoraciones/ValoracionesDeProductosView', $data);
    }

    public function valoracionesConProductos()
    {
        $dataConDescripProductos = $this->valoracionProductoModel->obtenerValoracionesConProductos();        // Lógica para valorar un producto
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
        $valoracionProducto = $this->valoracionProductoModel->obtenerValoracionesConProductos($productoId);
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

        if (!$this->validate($validation->getRules())) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Registrar la valoración del producto
        $data = [
            'producto_id' => $productoId,
            'descripcion' => $this->request->getPost('valoracion_descripcion'),
            'valor' => $this->request->getPost('valoracion_valor'),
            'fecha_creacion' => date('Y-m-d H:i:s'),
        ];

        if ($this->valoracionProductoModel->insert($data)) {
            return redirect()->to('valoraciones-productos' . $productoId)->with('mensaje', 'Valoración registrada correctamente.')->with('alerta', 'success');
        } else {
            return redirect()->back()->withInput()->with('mensaje', 'Error al registrar la valoración.')->with('alerta', 'danger');
        }
    }
}
