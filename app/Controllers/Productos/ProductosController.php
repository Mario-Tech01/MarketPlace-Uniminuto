<?php

namespace App\Controllers\Productos;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\ProductosModel;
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


    
    //Llamadas a base de datos
    public function obtenerCategoriasDeProductos()
    {
        $categoriasProductos = $this->db->table('categorias')->select('*')->get()->getResultArray();
        return $categoriasProductos;
    }

    public function obtenerProductosConCategorias()
    {
        $productosConCategorias = $this->db->table('productos')
            ->select('productos.*, categorias.nombre as categoria_nombre')
            ->join('categorias', 'categorias.id = productos.categoria_id')
            ->get()
            ->getResultArray();
        return $productosConCategorias;
    }

    public function obtenerProductosDesdeModelo()
    {
        $productos = $this->productosModel->select('*')->findAll();
        return ( $productos );
    }
    

    //Comprobaciones de existencia

    public function existeCategoria(){
        $categoriasProductos = $this->obtenerCategoriasDeProductos();
        if(empty($categoriasProductos)){
            $data = [
                'titulo' => 'Registro de Categoría de Producto',
                'descripcion' => 'Ingreso de datos para el registro de una nueva categoría de producto'
            ];
            return view('CategoriasProductos/registrarCategoriaProductoForm', $data);
        }
    }

    public function index()
    {
        $productos = $this->obtenerProductosConCategorias();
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
    public function registro()
    {
        $productos = $this->obtenerProductosConCategorias();
        $this->existeCategoria();//si no hay categorias, redirige a crear categoria, la funcion está arriba

        $data = [
                'titulo' => 'Registro de Productos nuevos',
                'descripcion' => 'Recuerda que debes crear una categoría primero
                y luego asignarla al producto que vas a crear.
                Tambien debes subir una imagen para el producto que vas a crear.',
                'productos' => $productos,
            ];
        return view('Productos/registroProductosForm', $data);
   }

    public function cargarTienda(){
        $data = $this->obtenerProductosDesdeModelo();
        $data['titulo'] = 'Tienda Online';
        $data['descripcion'] = 'Bienvenido a nuestra tienda de marketplace';
        return view('storeView', $data);
    }
}
