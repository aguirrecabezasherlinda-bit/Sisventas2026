<?php

namespace App\Controllers\Admin;

include_once __DIR__ . '/../../models/Admin/Roles.php';
include_once __DIR__ . '/../../models/Admin/Usuarios.php';
include_once __DIR__ . '/../../models/Admin/Ventas.php';

use Core\Controller;
use App\Models\Admin\Roles;
use App\Models\Admin\Usuarios;
use App\Models\Admin\Ventas;

class UsuariosController extends Controller
{
    protected $rolesModel;
    protected $usuariosModel;
    protected $ventasModel;

    public function __construct()
    {
        parent::__construct();
        // Inicializar los modelos necesarios para poder usarlos.
        $this->rolesModel = new Roles();
        $this->usuariosModel = new Usuarios();
        $this->ventasModel = new Ventas();
    }

    // Muestra la pagina principal con el listado de usuarios.
    public function index()
    {
        $usuarios = $this->usuariosModel->buscar();
        // Envia a la vista el módulo actual y el titulo de la página.
        $this->view('admin/usuarios/index', [
            'isAdmin'   => true,
            'usuarios'  => $usuarios,
            'module'    => 'admin',
            'pageTitle' => 'Usuarios',
        ]);
        exit;
    }

    public function nuevo()
    {
        // Estos roles se utilizan para llenar el selector del formulario de nuevo usuario.
        $roles = $this->rolesModel->roles_select();

        // Envía a la vista los datos necesarios para renderizar el formulario de nuevo usuario.
        $this->view('admin/usuarios/nuevo', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Nuevo Usuario',
            'roles'     => $roles
        ]);
        exit;
    }

    public function guardar()
    {
        $data = $_POST;
        // validar datos
        if (!empty($data['rol']) && !empty($data['nombre']) && !empty($data['apellidos']) && !empty($data['email']) && !empty($data['password'])) {
            // guardar usuario
            try {
                $resultado = $this->usuariosModel->registrar($data);
            } catch (\PDOException $e) {
                $resultado = false;
            }
            if ($resultado) {
                // notificar al usuario que el usuario se guardo correctamente
                $_SESSION['flash_success'] = 'Usuario guardado correctamente';
                // redireccionar a la lista de usuarios
                header('Location: ' . BASE_URL . '/admin/usuarios');
                exit;
            } else {
                // notificar al usuario que hubo un error al guardar el usuario
                $_SESSION['flash_error'] = 'Error al guardar el usuario (verifique que el correo no esté duplicado)';
                // redireccion al formulario de nuevo usuario
                header('Location: ' . BASE_URL . '/admin/usuarios/nuevo');
                exit;
            }
        } else {
            $_SESSION['flash_error'] = 'Error: Campos vacíos';
            header('Location: ' . BASE_URL . '/admin/usuarios/nuevo');
            exit;
        }
    }

    // metodo editar
    public function editar($id)
    {
        // Estos roles se utilizan para llenar el selector del formulario.
        $roles = $this->rolesModel->roles_select();
        // buscar un usuario por id
        $usuario = $this->usuariosModel->ver($id);
        if (!$usuario) {
            $_SESSION['flash_error'] = 'Usuario no encontrado';
            header('Location: ' . BASE_URL . '/admin/usuarios');
            exit;
        }
        // Envía a la vista los datos necesarios para renderizar el formulario.
        $this->view('admin/usuarios/editar', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'editar Usuario',
            'roles'     => $roles,
            'usuario'   => $usuario
        ]);
    }

    // metodo actualizar
    public function actualizar()
    {
        $data = $_POST;
        if (!empty($data['id']) && !empty($data['rol']) && !empty($data['nombre']) && !empty($data['apellidos']) && !empty($data['email'])) {
            // actualizar el usuario
            try {
                $respuesta = $this->usuariosModel->actualizar($data);
            } catch (\PDOException $e) {
                $respuesta = false;
            }
            if ($respuesta) {
                // notificar al usuario que el usuario se guardo correctamente
                $_SESSION['flash_success'] = "Usuario actualizado correctamente";
                // redireccion a la lista de usuarios
                header('Location: ' . BASE_URL . '/admin/usuarios');
                exit;
            } else {
                // notificar al usuario que hubo un error al guardar el usuario
                $_SESSION['flash_error'] = "Error al actualizar el usuario (verifique que el correo no esté duplicado)";
                $datos_2 = [
                    'id'        => $data['id'],
                    'rol_id'    => $data['rol'],
                    'nombre'    => $data['nombre'],
                    'apellidos' => $data['apellidos'],
                    'email'     => $data['email'],
                    'telefono'  => $data['telefono'] ?? '',
                    'activo'    => $data['estado'] ?? 1
                ];
                $roles = $this->rolesModel->roles_select();
                $this->view('admin/usuarios/editar', [
                    'isAdmin'   => true,
                    'module'    => 'admin',
                    'pageTitle' => 'editar Usuario',
                    'roles'     => $roles,
                    'usuario'   => $datos_2
                ]);
                exit;
            }
        } else {
            $_SESSION['flash_error'] = "Error: Campos vacíos";
            $datos_2 = [
                'id'        => $data['id'] ?? '',
                'rol_id'    => $data['rol'] ?? '',
                'nombre'    => $data['nombre'] ?? '',
                'apellidos' => $data['apellidos'] ?? '',
                'email'     => $data['email'] ?? '',
                'telefono'  => $data['telefono'] ?? '',
                'activo'    => $data['estado'] ?? 1
            ];
            $roles = $this->rolesModel->roles_select();
            $this->view('admin/usuarios/editar', [
                'isAdmin'   => true,
                'module'    => 'admin',
                'pageTitle' => 'editar Usuario',
                'roles'     => $roles,
                'usuario'   => $datos_2
            ]);
            exit;
        }
    }

    public function eliminar($id)
    {
        if ((int)$id === (int)($_SESSION['user_id'] ?? 0)) {
            $_SESSION['flash_error'] = "No puedes eliminar tu propio usuario en sesión";
            header('Location: ' . BASE_URL . '/admin/usuarios');
            exit;
        }
        $ventas = $this->ventasModel->ver_ventas_Id_usuario($id);
        if ($ventas) {
            $_SESSION['flash_error'] = "No se puede eliminar el usuario porque tiene ventas asociadas";
            header('Location: ' . BASE_URL . '/admin/usuarios');
            exit;
        } else {
            $eliminar = $this->usuariosModel->eliminar($id);
            if ($eliminar) {
                $_SESSION['flash_success'] = "Usuario eliminado correctamente";
                header('Location: ' . BASE_URL . '/admin/usuarios');
                exit;
            } else {
                $_SESSION['flash_error'] = "Error al eliminar el usuario";
                header('Location: ' . BASE_URL . '/admin/usuarios');
                exit;
            }
        }
    }
}
