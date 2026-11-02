<?php

namespace App\Controllers\Admin;

include_once __DIR__ . '/../../models/Admin/Usuarios.php';
include_once __DIR__ . '/../../models/Admin/Roles.php';

use Core\Controller;
use App\Models\Admin\Usuarios;
use App\Models\Admin\Roles;

class UsuariosController extends Controller
{
    protected $usuariosModel;
    protected $rolesModel;
    public function __construct()
    {
        $this->usuariosModel = new Usuarios();
        $this->rolesModel = new Roles();
    }
    public function index()
    {
        $usuarios = $this->usuariosModel->obtenerTodos();

        $this->view('admin/usuarios/index', [
            'isAdmin'  => true,
            'usuarios'  => $usuarios,
            'module'    => 'admin',
            'pageTitle' => 'Usuarios',

        ]);
        exit;
    }

    public function nuevo()
    {
        $roles = $this->usuariosModel->obtenerRoles();

        $this->view('admin/usuarios/nuevo', [
            'isAdmin'  => true,
            'module'    => 'admin',
            'pageTitle' => 'Nuevo Usuario',
            'roles'     => $roles
        ]);
        exit;
    }

    public function guardar()
    {
            $data = $_POST;

            if (!empty($data['rol']) && !empty($data['nombre'])) && !empty ($data['apellidos']) && !empty($data['email']) && !empty($data['password']) && !empty($data['telefono']) && !empty($data['fecha']) {
                $resultado = $this->usuariosModel->registrar($data);

                if ($resultado) { header('Location: ' . BASE_URL . '/admin/usuarios');

                $_SESSION['flash_success'] = 'Usuario guardado correctamente';
                header('Location: ' . BASE_URL . '/admin/usuarios');
                } else {
                    $_SESSION['flash_error'] = 'Error al guardar el usuario';
                    header('Location: ' . BASE_URL . '/admin/usuarios/nuevo');
                }
                
                }else{
                      header('Location: ' . BASE_URL . '/admin/usuarios/nuevo');
                }
    }
        

    public function actualizar($id = null)
    {
        // Estas categorías se utilizan para llenar el selector del formulario.
        $roles = $this->usuariosModel->obtenerRoles();
        //buscar un producto por id
        $usuario = $this->usuariosModel->obtenerPorId($id);
        //var_dump($producto); 
        // Envía a la vista los datos necesarios para renderizar el formulario.
        $this->view('admin/usuarios/editar', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'editar Usuario',
            'roles' => $roles,
            'usuario' => $usuario
        ]);
    }

    public function actualizar()
    {
        $data = $_POST;
        if (!empty($data['rol']) && !empty($data['nombre']) && !empty($data['nombre']) && !empty($data['descripcion']) && !empty($data['precio']) && !empty($data['stock'])) {
            // actualizar el producto
            $respuesta = $this->productosModel->actualizar($data);
            if ($respuesta) {
                //notificar al usuario que el producto se guardo correctamente
                $_SESSION['flash_success'] = "Producto actualizado correctamente";
                //redireccion a la lista de productos
                header('Location: ' . BASE_URL . '/admin/productos');
            } else {
                //notificar al usuario que hubo un error al guardar el producto
                $_SESSION['flash_error'] = "Error al actualizar el producto";
                //redireccion al formulario de nuevo producto
                $datos_2 = [
                    'id' => $data['id'],
                    'codigo_sku' => $data['codigo'],
                    'categoria_id' => $data['categoria'],
                    'nombre' => $data['nombre'],
                    'descripcion' => $data['descripcion'],
                    'precio_venta' => $data['precio'],
                    'stock_actual' => $data['stock'],
                    'activo' => $data['estado']
                ];
                $categorias = $this->categoriasModel->categorias_select();
                $this->view('admin/productos/editar', [
                    'isAdmin'   => true,
                    'module'    => 'admin',
                    'pageTitle' => 'editar Producto',
                    'categorias' => $categorias,
                    'producto' => $datos_2
                ]);
            }
        } else {
            $_SESSION['flash_error'] = "Error: Campos vacíos";
            $datos_2 = [
                    'id' => $data['id'],
                    'codigo_sku' => $data['codigo'],
                    'categoria_id' => $data['categoria'],
                    'nombre' => $data['nombre'],
                    'descripcion' => $data['descripcion'],
                    'precio_venta' => $data['precio'],
                    'stock_actual' => $data['stock'],
                    'activo' => $data['estado']
                ];
                $categorias = $this->categoriasModel->categorias_select();
                $this->view('admin/productos/editar', [
                    'isAdmin'   => true,
                    'module'    => 'admin',
                    'pageTitle' => 'editar Producto',
                    'categorias' => $categorias,
                    'producto' => $datos_2
                ]);
                exit;
        }
    }

    public function eliminar($id){
        $detalle_ventas = $this->ventasModel->ver_detalle_ventas_Id_producto($id);
        if($detalle_ventas){
            $_SESSION['flash_error'] = "No se puede eliminar el producto porque tiene ventas asociadas";
            header('Location: ' . BASE_URL . '/admin/productos');
        }else{
            $eliminar = $this->productosModel->eliminar($id);
            if($eliminar){
                $_SESSION['flash_success'] = "Producto eliminado correctamente";
                header('Location: ' . BASE_URL . '/admin/productos');
            }else{
                $_SESSION['flash_error'] = "Error al eliminar el producto";
                header('Location: ' . BASE_URL . '/admin/productos');
            }
        }
    }
}
    
        
   