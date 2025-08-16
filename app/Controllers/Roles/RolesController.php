<?php

namespace App\Controllers\Roles;

use App\Controllers\BaseController;
use App\Database\Migrations\Roles;
use App\Models\Roles\RolesModel;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\I18n\Time;

class RolesController extends BaseController
{
    // Instancia del modelo de roles
    private $rolesModel;

    public function __construct()
    {
        $this->rolesModel = new RolesModel();
    }

    // Método para mostrar la lista de roles
    public function index()
    {
        $roles = $this->rolesModel->select('*')->findAll();
        $data = [
            'titulo' => 'Roles',
            'descripcion' => 'Lista de roles registrados',
            'roles' => $roles,
            'alerta' => session()->getFlashdata('alerta') ?? '',
            'mensaje' => session()->getFlashdata('mensaje') ?? ''
        ];
        //var_dump($data);
        return view('roles/rolesLista', $data);
    }

    // Método para mostrar el formulario de registro de roles
    public function registro()
    {
        $data = [
            'titulo' => 'Registro de Rol',
            'descripcion' => 'Ingreso de datos para el registro de un nuevo rol'
        ];
        return view('roles/rolesForm', $data);
    }

    // Método para crear un nuevo rol
    public function crear()
    {
        $nombre = $this->request->getPost('nombre_rol');
        
        $rol = [
            'nombre' => $nombre,
            'fecha_creacion' => Time::now()->toDateTimeString(),
            'fecha_modificacion' => Time::now()->toDateTimeString(),
        ];
        $this->rolesModel->insert($rol);
        return redirect()->back()->with('mensaje', 'Rol creado exitosamente.')
            ->with('alerta', 'success');


    }

    // Métodos para editar, actualizar 
    public function editar($rol_id)
    {
        $rol = $this->rolesModel->select('*')->where('id', $rol_id)->first();

        return view('roles/rolesEditForm', [
            'titulo' => 'Editar Rol',
            'descripcion' => 'Ingresa el nuevo nombre para este rol',
            'rol' => $rol
        ]);
    }

    // Método para actualizar un rol
    public function actualizar($rol_id)
    {
        
        $rol = $this->request->getPost('nombre_rol');

        
        $fecha_modificacion = Time::now()->toDateTimeString();
        $data = [
            'nombre' => $rol,
            'fecha_modificacion' => $fecha_modificacion
        ];

        $this->rolesModel->update($rol_id, $data);
        //return redirect()->to('roles')->with('message', 'Rol creado exitosamente.');
        return redirect()->to('/roles')
            ->with('mensaje', 'Rol actualizado exitosamente.')
            ->with('alerta', 'primary');
    }

    // Método para eliminar un rol
    public function eliminar($rol_id)
    {
        $this->rolesModel->delete($rol_id);
        return redirect()->to('/roles')
            ->with('mensaje', 'Rol eliminado exitosamente.')
            ->with('alerta', 'danger');
    }
}
