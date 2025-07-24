<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\Categorias as ModelsCategorias;
use CodeIgniter\HTTP\ResponseInterface;

class Categorias extends BaseController
{
    // Declaracion de propiedades
    private $categoriasModel;

    public function __construct()
    {
        $this->categoriasModel = new ModelsCategorias();
    }

    public function index()
    {
        //
        $categorias = $this->categoriasModel->select('*')->findAll();
        
        $data=[
            'categorias'=> $categorias,
            'titulo' => 'Categorias',
        ];

        return view('Categorias/categoriasView', $data);
    }
}
