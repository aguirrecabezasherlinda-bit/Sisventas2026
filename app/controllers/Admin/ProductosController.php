<?php

namespace App\Controllers\Admin;

include_once __DIR__ . '/../../models/Admin/Categorias.php';
include_once __DIR__ . '/../../models/Admin/Productos.php';
include_once __DIR__ . '/../../models/Admin/Ventas.php';

use Core\Controller;
use App\Models\Admin\Categorias;
use App\Models\Admin\Productos;
use App\Models\Admin\Ventas;

class ProductosController extends Controller
{
    protected $categoriasModel;
    protected $productosModel;
    protected $ventasModel;
    public function __construct()
    {
        // Inicializar el modelo de categorías para poder usarlo.
        $this->categoriasModel = new Categorias();
        $this->productosModel = new Productos();
        $this->ventasModel = new Ventas();
    }
    //Muestra la pagina principal con el listado de productos.
    public function index()
    {
        $productos = $this->productosModel->buscar();
        //Envia a la vista el módulo actual y el titulo de la página.
        $this->view('admin/productos/index', [
            'isAdmin'     => true,
            'productos' => $productos,
            'module'    => 'admin',
            'pageTitle' => 'Productos',

        ]);
        exit;
    }
    public function nuevo()
    {
        //Estas categorias se se utilizan para llenar el selector del formulario de nuevo producto.
        $categorias = $this->categoriasModel->categorias_select();


        //Envía la vista los datos necesarios para renderizar el formulario de nuevo producto.
        $this->view('admin/productos/nuevo', [
            'isAdmin'     => true,
            'module'    => 'admin',
            'pageTitle' => 'Nuevo Producto',
            'categorias' => $categorias

        ]);
        exit;
    }
    public function guardar()
    {
        $data = $_POST;
        //validar datos
        if (!empty($data['categoria']) && !empty($data['codigo']) && !empty($data['nombre']) && !empty($data['descripcion']) && !empty($data['precio']) && !empty($data['stock'])) {
            //guardar producto
            //llmar al modelo de productos para guardar el producto en la base de datos
            $resultado = $this->productosModel->registrar($data);
            if ($resultado) {
                header('Location: ' . BASE_URL . '/admin/productos');
                //notificar al usuario que el producto se guardo correctamente
                $_SESSION['flash_success'] = 'Producto guardado correctamente';
                //redireccionar a la lista de productos
                header('Location: ' . BASE_URL . '/admin/productos');
            } else {
                //notificar al usuario que hubo un error al guardar el producto
                $_SESSION['flash_error'] = 'Error al guardar el producto';
                //redireccion al formulario de nuevo producto
                header('Location: ' . BASE_URL . '/admin/productos/nuevo');
            }
        } else {
            header('Location: ' . BASE_URL . '/admin/productos/nuevo');
        }
    }
    //metodo editar
    public function editar($id)
    {
        // Estas categorías se utilizan para llenar el selector del formulario.
        $categorias = $this->categoriasModel->categorias_select();
        //buscar un producto por id
        $producto = $this->productosModel->ver($id);
        //var_dump($producto); 
        // Envía a la vista los datos necesarios para renderizar el formulario.
        $this->view('admin/productos/editar', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'editar Producto',
            'categorias' => $categorias,
            'producto' => $producto
        ]);
    }
    //metodo actualizar
    public function actualizar()
    {
        $data = $_POST;
        if (!empty($data['categoria']) && !empty($data['codigo']) && !empty($data['nombre']) && !empty($data['descripcion']) && !empty($data['precio']) && !empty($data['stock'])) {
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
