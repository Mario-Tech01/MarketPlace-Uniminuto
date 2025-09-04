<?php

namespace App\Controllers\CategoriasProductos;

use App\Controllers\BaseController;
use App\Models\CategoriasProductos\CategoriasProductosModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\I18n\Time;

class CategoriasProductosController extends BaseController
{
    // Instancia del modelo de categorías de productos
    protected $CategoriasProductosModel;

    public function __construct()
    {
        $this->CategoriasProductosModel = new CategoriasProductosModel();
    }

    public function index()
    {
        $categoriasProductos = $this->CategoriasProductosModel->select('*')->findAll();
        $data = [
            'titulo' => 'Categorías de Productos',
            'descripcion' => 'Lista de categorías de productos',
            'categorias' => $categoriasProductos,
            'alerta' => session()->getFlashdata('alerta') ?? '',
            'mensaje' => session()->getFlashdata('mensaje') ?? ''
        ];

        return view('CategoriasProductos/categoriasProductosView', $data);
    }

    // Metodo para mostrar el formulario de registro de una nueva categoría de producto
    public function registrarNuevaCategoria()
    {

        $data = [
            'titulo' => 'Registrar Nueva Categoría',
            'descripcion' => 'Formulario para registrar una nueva categoría de producto',
        ];
        return view('CategoriasProductos/registrarCategoriaProductoForm', $data);
    }

    // Metodo para crear una nueva categoría de producto
    public function crearNuevaCategoria()
    {
        $nombreCategoria = $this->request->getPost('nombre-categoria');  
        $categoria = [
            'nombre' => $nombreCategoria,
            'fecha_creacion' => Time::now()->toDateTimeString(),
            'fecha_modificacion' => Time::now()->toDateTimeString(),
        ];
        $this->CategoriasProductosModel->insert($categoria);
        return redirect()->back()->with('mensaje', 'Categoría creada exitosamente.')
            ->with('alerta', 'success');
        /*return redirect()->to(route_to('categorias-productos'))
            ->with('mensaje', 'Categoría creada exitosamente.')
            ->with('alerta', 'success');*/
    }

    // Metodo para mostrar el formulario de edición de una categoría de producto
    public function editarCategoriaProducto($id)
    {
        $categoria = $this->CategoriasProductosModel->find($id);
        if (!$categoria) {
            return redirect()->to(route_to('categorias-productos'))
                ->with('mensaje', 'Categoría no encontrada.')
                ->with('alerta', 'danger');
        }

        $data = [
            'titulo' => 'Editar Categoría de Producto',
            'descripcion' => 'Formulario para editar una categoría de producto',
            'categoria' => $categoria,
        ];

        return view('CategoriasProductos/categoriasProductosEditForm', $data);
    }

    // Metodo para actualizar una categoría de producto
    public function actualizarCategoriaProducto($id)
    {
        $categoria = $this->CategoriasProductosModel->find($id);
        if (!$categoria) {
            return redirect()->to(route_to('categorias-productos'))
                ->with('mensaje', 'Categoría no encontrada.')
                ->with('alerta', 'danger');
        }

        $nombreCategoria = $this->request->getPost('nombre-categoria');
        $datosActualizados = [
            'nombre' => $nombreCategoria,
            'fecha_modificacion' => Time::now()->toDateTimeString(),
        ];

        $this->CategoriasProductosModel->update($id, $datosActualizados);

        return redirect()->to(route_to('categorias-productos'))
            ->with('mensaje', 'Categoría actualizada exitosamente.')
            ->with('alerta', 'success');
    }

    // Metodo para eliminar una categoría de producto
    public function eliminarCategoriaProducto($id)
    {
        $categoria = $this->CategoriasProductosModel->find($id);
        if (!$categoria) {
            return redirect()->to(route_to('categorias-productos'))
                ->with('mensaje', 'Categoría no encontrada.')
                ->with('alerta', 'danger');
        
        }
        $this->CategoriasProductosModel->delete($id);
        return redirect()->to(route_to('categorias-productos'))
            ->with('mensaje', 'Categoría eliminada exitosamente.')
            ->with('alerta', 'success');
    }

        
}