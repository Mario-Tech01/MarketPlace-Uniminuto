<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductosModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class ProductosController extends BaseController
{
    // Instancia del modelo de productos
    private $productosModel;

    // Instancia de la base de datos
    protected $db;

    // Se define el constructor para cargar el modelo de productos
    public function __construct()
    {
        $this->productosModel = new ProductosModel();
        $this->db = Database::connect();
    }
    
    public function obtenerProductosDesdeModelo()
    {
        $productos = $this->productosModel->select('*')->findAll();
        
        $data=[
            'titulo' => 'Productos',
            'descripcion' => 'Lista de productos registrados',
            'productos'=> $productos,
            'alerta' => session()->getFlashdata('alerta') ?? '',
            'mensaje' => session()->getFlashdata('mensaje') ?? ''
        ];
        return ( $data );
    }
    
    public function index()
    {
        $productos = $this->productosModel->select('*')->findAll();
        
        $data=[
            'titulo' => 'Productos',
            'descripcion' => 'Lista de productos registrados',
            'productos'=> $productos,
            'alerta' => session()->getFlashdata('alerta') ?? '',
            'mensaje' => session()->getFlashdata('mensaje') ?? ''
        ];

        return view('Productos/productosView', $data);
    }

    // Método para mostrar el formulario de registro de productos
    public function registro(){
        $categorias = $this->db->table('categorias')->select('*')->get()->getResultArray();
        if(empty($categorias)){
            $data = [
                'titulo' => 'Registro de Categoría de Producto',
                'descripcion' => 'Ingreso de datos para el registro de una nueva categoría de producto'
            ];
            return view('CategoriasProductos/registrarCategoriaProductoForm', $data);
        }
        $data = [
            'titulo' => 'Registro de Productos',
            'descripcion' => 'Ingreso de datos para el registro de un nuevo producto',
            'categorias' => $categorias,
            'alerta' => session()->getFlashdata('alerta') ?? 'warning',
            'mensaje' => session()->getFlashdata('mensaje') ?? 'Cree una categoría antes de crear un producto'
        ];
        return view('Productos/productosForm', $data);

    }

    public function cargarTienda(){
        $data = $this->obtenerProductosDesdeModelo();
        $data['titulo'] = 'Tienda Online';
        $data['descripcion'] = 'Bienvenido a nuestra tienda de marketplace';
        return view('storeView', $data);
    }
}
