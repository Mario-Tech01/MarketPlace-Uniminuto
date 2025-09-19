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

    public function existeCategoriaProducto(){
        $categoriasProductos = $this->obtenerCategoriasDeProductos();
        if(empty($categoriasProductos)){
            $data = [
                'titulo' => 'Registro de Categoría de Producto',
                'descripcion' => 'Ingreso de datos para el registro de una nueva categoría de producto'
            ];
            return view('CategoriasProductos/registrarCategoriaProductoForm', $data);
        }
    }

    public function moverImagenProducto($imagen){
        // Mover la imagen a la carpeta de destino
        $nuevoNombreImagen = $imagen->getRandomName();
        $imagen->move(FCPATH . 'Uploads/FotosProductos/', $nuevoNombreImagen);
        return $nuevoNombreImagen;
    }

    public function index()
    {
        $productos = $this->obtenerProductosConCategorias();
        $categoriasProductos = $this->obtenerCategoriasDeProductos();
        $data=[
            'titulo' => 'Productos',
            'descripcion' => 'Lista de productos registrados',
            'productos'=> $productos,
            'alerta' => session()->getFlashdata('alerta') ?? '',
            'mensaje' => session()->getFlashdata('mensaje') ?? ''
            ,'categoriasProductos' => $categoriasProductos
        ];
        return view('Productos/productosView', $data);
    }

    // Método para mostrar el formulario de registro de productos
    public function nuevoProducto()
    {
        $this->existeCategoriaProducto();//si no hay categorias, redirige a crear categoria, la funcion está arriba
        $productos = $this->obtenerProductosConCategorias();
        $categoriasProductos = $this->obtenerCategoriasDeProductos();
        $data = [
                'titulo' => 'Registro de Productos nuevos',
                'descripcion' => 'Recuerda que debes crear una categoría primero
                y luego asignarla al producto que vas a crear.
                Tambien debes subir una imagen para el producto que vas a crear.',
                'productos' => $productos,
                'categoriasProductos' => $categoriasProductos
            ];
        return view('Productos/registroProductosForm', $data);
   }

    // Método para manejar el envío del formulario de registro de productos
    public function crearNuevoProducto()
    {
        $this->existeCategoriaProducto();//si no hay categorias, redirige a crear categoria, la funcion está arriba
        $nombreProducto = $this->request->getPost('nombre_producto');
        $descripcion = $this->request->getPost('descripcion');
        $precioVenta = $this->request->getPost('precio_venta');
        $categoriaId = $this->request->getPost('categoria_id');
        $imagen = $this->request->getFile('imagen');

        // Validar que se haya seleccionado una categoría
        if ($categoriaId === 'Selecciona una categoría') {
            return redirect()->back()->withInput()->with('alerta', 'error')->with('mensaje', 'Debes seleccionar una categoría válida.');
        }

        // Validar que se haya subido una imagen
        if (!$imagen->isValid() || $imagen->getError() !== UPLOAD_ERR_OK) {
            return redirect()->back()->withInput()->with('alerta', 'error')->with('mensaje', 'Debes subir una imagen válida para el producto.');
        }

        // Mover la imagen a la carpeta de destino
        //$this->moverImagenProducto($imagen);
        //$imagen = $this->request->getFile('imagen');
        $nuevoNombreImagen = $imagen->getRandomName();
        $imagen->move(FCPATH . 'Uploads/FotosProductos/', $nuevoNombreImagen);

        // Preparar los datos para insertar en la base de datos
        $datosProducto = [
            'nombre' => $nombreProducto,
            'descripcion' => $descripcion,
            'precio_venta' => $precioVenta,
            'categoria_id' => $categoriaId,
            'imagen' => $nuevoNombreImagen,
            'estado' => 'activo',
            'fecha_creacion' => date('Y-m-d H:i:s'),
            'fecha_modificacion' => date('Y-m-d H:i:s')
        ];

        // Insertar el nuevo producto en la base de datos
        if ($this->productosModel->insert($datosProducto)) {
            return redirect()->to('/productos')->with('alerta', 'success')->with('mensaje', 'Producto registrado exitosamente.');
        } else {
            return redirect()->back()->withInput()->with('alerta', 'error')->with('mensaje', 'Error al registrar el producto. Por favor, intenta nuevamente.');
        }
    }

    public function cargarTienda(){
        $productos = $this->obtenerProductosDesdeModelo();
        $data=[
            'titulo' => 'Productos',
            'descripcion' => 'Lista de productos registrados',
            'productos'=> $productos,
            'alerta' => session()->getFlashdata('alerta') ?? '',
            'mensaje' => session()->getFlashdata('mensaje') ?? ''
        ];
        $data['titulo'] = 'Tienda Online';
        $data['descripcion'] = 'Bienvenido a nuestra tienda de marketplace';
        return view('storeView', $data);
    }
}
