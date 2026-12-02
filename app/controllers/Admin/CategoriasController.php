<?php
namespace App\Controllers\Admin;

use Core\Controller;

// Incluir los modelos necesarios
require_once __DIR__ . '/../../models/Admin/Categorias.php';

use App\Models\Admin\Categorias;

class CategoriasController extends Controller
{
    protected $categoriaModel;

    public function __construct()
    {
        parent::__construct();
        $this->categoriaModel = new Categorias();
    }

    public function index()
    {
        $this->view('admin/categorias/index', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Categorías'
        ]);
        exit;
    }

    public function datatable()
    {
        header('Content-Type: application/json; charset=utf-8');
        $draw = isset($_GET['draw']) ? intval($_GET['draw']) : 1;
        $start = isset($_GET['start']) ? intval($_GET['start']) : 0;
        $length = isset($_GET['length']) ? intval($_GET['length']) : 10;
        $orderColumnIndex = isset($_GET['order'][0]['column']) ? intval($_GET['order'][0]['column']) : 0;
        $orderDir = isset($_GET['order'][0]['dir']) ? $_GET['order'][0]['dir'] : 'asc';

        $filters = [];
        $resultado = $this->categoriaModel->obtenerCategorias($start, $length, $orderColumnIndex, $orderDir, $filters);

        echo json_encode([
            'draw'            => $draw,
            'recordsTotal'    => $resultado['total'],
            'recordsFiltered' => $resultado['total'],
            'data'            => $resultado['data']
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function nuevo()
    {
        $this->view('admin/categorias/nuevo', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Nueva Categoría'
        ]);
        exit;
    }

    public function editar($id)
    {
        $categoria = $this->categoriaModel->ver($id);
        if (!$categoria) {
            $_SESSION['flash_error'] = 'Categoría no encontrada';
            header('Location: ' . BASE_URL . '/admin/categorias');
            exit;
        }
        $this->view('admin/categorias/editar', [
            'isAdmin'   => true,
            'module'    => 'admin',
            'pageTitle' => 'Editar Categoría',
            'categoria' => $categoria
        ]);
        exit;
    }

    public function guardar()
    {
        if (\Core\Auth::esAdmin()) {
            $nombre = trim($_POST['nombre'] ?? '');
            if ($nombre === '') {
                $_SESSION['flash_error'] = 'El nombre de la categoría es obligatorio';
                $redirect = !empty($_POST['id']) ? '/admin/categorias/editar/' . (int)$_POST['id'] : '/admin/categorias/nuevo';
                header('Location: ' . BASE_URL . $redirect);
                exit;
            }
            $data = [
                'id'          => $_POST['id'] ?? null,
                'nombre'      => $nombre,
                'descripcion' => trim($_POST['descripcion'] ?? ''),
                'activo'      => $_POST['activo'] ?? 1
            ];
            $ok = $this->categoriaModel->guardar($data);
            if ($ok) {
                $_SESSION['flash_success'] = !empty($data['id']) ? 'Categoría actualizada correctamente' : 'Categoría guardada correctamente';
            } else {
                $_SESSION['flash_error'] = 'Error al guardar la categoría';
            }
        }
        header('Location: ' . BASE_URL . '/admin/categorias');
        exit;
    }

    public function eliminar($id)
    {
        if (\Core\Auth::esAdmin()) {
            $productos = $this->categoriaModel->tieneProductos($id);
            if ($productos) {
                $_SESSION['flash_error'] = 'No se puede eliminar la categoría porque tiene productos asociados';
            } else {
                $ok = $this->categoriaModel->eliminar($id);
                if ($ok) {
                    $_SESSION['flash_success'] = 'Categoría eliminada correctamente';
                } else {
                    $_SESSION['flash_error'] = 'Error al eliminar la categoría';
                }
            }
        }
        header('Location: ' . BASE_URL . '/admin/categorias');
        exit;
    }
}
