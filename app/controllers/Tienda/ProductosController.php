<?php

namespace App\Controllers\Tienda;

use Core\Controller;
use Core\Model;
use PDO;

class ProductosController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $db = (new Model())->getDB();
        $q = trim($_GET['q'] ?? '');
        $categoriaId = isset($_GET['categoria']) && $_GET['categoria'] !== '' ? (int)$_GET['categoria'] : null;

        $where = ['p.activo = 1', 'c.activo = 1'];
        $params = [];

        if ($q !== '') {
            $where[] = '(p.nombre LIKE :q OR p.descripcion LIKE :q OR p.codigo_sku LIKE :q)';
            $params[':q'] = '%' . $q . '%';
        }
        if ($categoriaId) {
            $where[] = 'p.categoria_id = :categoria_id';
            $params[':categoria_id'] = $categoriaId;
        }

        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY p.id DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $productos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $categorias = $db->query("SELECT id, nombre FROM categorias WHERE activo = 1 ORDER BY nombre ASC")
            ->fetchAll(PDO::FETCH_ASSOC);

        $this->view('tienda/productos/index', [
            'isTienda'             => true,
            'module'               => 'tienda',
            'pageTitle'            => 'Productos',
            'productos'            => $productos,
            'categorias'           => $categorias,
            'busqueda'             => $q,
            'categoriaSeleccionada' => $categoriaId
        ]);
        exit;
    }

    public function ver($id)
    {
        $db = (new Model())->getDB();
        $stmt = $db->prepare("SELECT p.*, c.nombre AS categoria_nombre
                              FROM productos p
                              INNER JOIN categorias c ON p.categoria_id = c.id
                              WHERE p.id = :id AND p.activo = 1 LIMIT 1");
        $stmt->execute([':id' => (int)$id]);
        $producto = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$producto) {
            $_SESSION['flash_error'] = 'Producto no encontrado';
            header('Location: ' . BASE_URL . '/tienda/productos');
            exit;
        }

        $this->view('tienda/productos/ver', [
            'isTienda'  => true,
            'module'    => 'tienda',
            'pageTitle' => $producto['nombre'],
            'producto'  => $producto
        ]);
        exit;
    }
}
