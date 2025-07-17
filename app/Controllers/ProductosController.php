<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductosModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProductosController extends BaseController
{
    private $productosModel;
    public function __construct()
    {
        $this->productosModel = new ProductosModel();
    }
    
    
    public function index()
    {
        //
        $$productos = $this->productosModel->select('*')->findAll();
        
        $data=[
            'productos'=> $productos,
            'titulo' => 'Productos',
        ];

        return view('Productos/productosView', $data);
    }
}
