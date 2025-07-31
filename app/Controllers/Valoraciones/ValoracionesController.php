<?php

namespace App\Controllers\Valoraciones;

use App\Controllers\BaseController;
use App\Models\Valoraciones\ValoracionesModel;
use CodeIgniter\HTTP\ResponseInterface;

class ValoracionesController extends BaseController
{
    private $valoracionesModel;
    public function __construct()
    {
        $this->valoracionesModel = new ValoracionesModel();
    }

    public function index()
    {
        //
        $valoraciones = $this->valoracionesModel->select('*')->findAll();

        $data = [
            'valoraciones' => $valoraciones,
            'titulo' => 'Valoraciones',
        ];
        return view('Valoraciones/ValoracionesView', $data);
    }
}
