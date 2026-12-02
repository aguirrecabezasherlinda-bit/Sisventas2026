<?php

namespace App\Controllers\Tienda;

use Core\Controller;
use Core\Model;
use PDO;

class CategoriasController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $db = (new Model())->getDB();
        $sql = "SELECT c.*, COUNT(p.id) AS total_productos
                FROM categorias c
                LEFT JOIN productos p ON p.categoria_id = c.id AND p.activo = 1
                WHERE c.activo = 1
                GROUP BY c.id
                ORDER BY c.nombre ASC";
        $categorias = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $this->view('tienda/categorias/index', [
            'isTienda'   => true,
            'module'     => 'tienda',
            'pageTitle'  => 'Categorías',
            'categorias' => $categorias
        ]);
        exit;
    }

    public function ver($id)
    {
        header('Location: ' . BASE_URL . '/tienda/productos?categoria=' . (int)$id);
        exit;
    }
}
