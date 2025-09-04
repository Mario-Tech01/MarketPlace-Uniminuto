<?php

namespace App\Controllers\Usuarios;

use App\Controllers\BaseController;
use App\Database\Migrations\Categorias;
use App\Database\Migrations\Usuarios;
use App\Models\Usuarios\UsuariosModel;;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\I18n\Time;
use Config\Database;

class UsuariosController extends BaseController
{
    //Instancia del modelo de usuarios
    private $usuariosModel;

    // Instancia de la base de datos
    protected $db;

    // Se define el constructor para cargar el modelo de usuarios
    public function __construct()
    {
        $this->usuariosModel = new UsuariosModel();
        $this->db = Database::connect();
    }

    // Método para mostrar la lista de usuarios
    public function index()
    {
        $usuarios = $this->usuariosModel->select('*')->findAll();
        $data = [
            'titulo' => 'Usuarios',
            'descripcion' => 'Lista de usuarios registrados',
            'usuarios' => $usuarios,
            'alerta' => session()->getFlashdata('alerta') ?? '',
            'mensaje' => session()->getFlashdata('mensaje') ?? ''
        ];
        return view('usuarios/usuariosLista', $data);
    }

    // Método para mostrar el formulario de registro de usuarios
    public function registro()
    {
        $roles = $this->db->table('roles')->select('*')->get()->getResultArray();
        if (empty($roles)) {
            $data = [
                'titulo' => 'Registro de Rol',
                'descripcion' => 'Ingreso de datos para el registro de un nuevo rol'
            ];
            return view('roles/rolesForm', $data);
        }
        $data = [
            'titulo' => 'Registro de Usuarios',
            'descripcion' => 'Ingreso de datos para el registro de un nuevo usuario',
            'roles' => $roles,
            'alerta' => session()->getFlashdata('alerta') ?? 'warning',
            'mensaje' => session()->getFlashdata('mensaje') ?? 'Cree un rol antes de crear un usuario'
        ];
        return view('usuarios/usuariosForm', $data);

    }

    

    // Método para crear un nuevo usuario
    public function crear()
    {
        $nombreCompleto = $this->request->getPost('nombre_completo');
        $correo = $this->request->getPost('correo');
        $contrasena = $this->request->getPost('contrasena');
        $telefono = $this->request->getPost('telefono');
        $fechaNacimiento = $this->request->getPost('fecha_nacimiento');
        $rolId = $this->request->getPost('rol');

        $usuario = [
            'nombre_completo' => $nombreCompleto,
            'correo' => $correo,
            'contrasena' => password_hash($contrasena, PASSWORD_DEFAULT), // Encriptar la contraseña
            'telefono' => $telefono,
            'fecha_nacimiento' => $fechaNacimiento,
            'estado' => 'activo', // Estado por defecto
            'fecha_creacion' => Time::now()->toDateTimeString(),
            'fecha_modificacion' => Time::now()->toDateTimeString(),
            'rol_id' => $rolId  // Asignar un rol por defecto, puede ser modificado según la lógica de tu aplicación
        ];
        $this->usuariosModel->insert($usuario);
        
        return redirect()->to('/usuarios')
            ->with('mensaje', 'Usuario creado exitosamente.')
            ->with('alerta', 'success');
    }

    
    // Métodos para editar, actualizar 
    public function editar($usuario_id)
    {
        $usuario = $this->usuariosModel->select('*')->where('id', $usuario_id)->first();

        return view('usuarios/usuariosEditForm', [
            'titulo' => 'Editar Usuario',
            'descripcion' => 'Actualiza los datos de este usuario',
            'usuario' => $usuario
        ]);
    }

    // Método para actualizar un usuario
    public function actualizar($usuario_id)
    {

        $contrasena = $this->request->getPost('contrasena');
        $data = [
            'nombre_completo' => $this->request->getPost('nombre_completo'),
            'contrasena' =>  password_hash($contrasena, PASSWORD_DEFAULT), // Encriptar la contraseña
            'telefono' => $this->request->getPost('telefono'),
            'fecha_modificacion' => Time::now()->toDateTimeString(),
        ];

        $this->usuariosModel->update($usuario_id, $data);
        return redirect()->to('/usuarios')
            ->with('mensaje', 'Usuario actualizado exitosamente.')
            ->with('alerta', 'primary');
    }

    // Método para eliminar un rol
    public function eliminar($usuario_id)
    {
        $this->usuariosModel->delete($usuario_id);
        return redirect()->to('/usuarios')
            ->with('mensaje', 'Usuario eliminado exitosamente.')
            ->with('alerta', 'danger');
    }



}
