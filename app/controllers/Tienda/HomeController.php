<?php

namespace App\Controllers\Tienda;

use Core\Controller;
use Core\Model;
use PDO;

class HomeController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $db = (new Model())->getDB();

        $categorias = $db->query("SELECT id, nombre, descripcion FROM categorias WHERE activo = 1 ORDER BY nombre ASC")
            ->fetchAll(PDO::FETCH_ASSOC);

        $productos = $db->query("SELECT p.*, c.nombre AS categoria_nombre
                                 FROM productos p
                                 INNER JOIN categorias c ON p.categoria_id = c.id
                                 WHERE p.activo = 1 AND c.activo = 1
                                 ORDER BY p.id DESC
                                 LIMIT 12")
            ->fetchAll(PDO::FETCH_ASSOC);

        $this->view('tienda/index', [
            'isTienda'   => true,
            'pageTitle'  => 'Sistema de Tienda',
            'module'     => 'tienda',
            'categorias' => $categorias,
            'productos'  => $productos
        ]);
    }
}
