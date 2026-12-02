<?php

namespace App\Controllers\Tienda;

use Core\Controller;
use Core\Model;
use PDO;

class OfertasController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $db = (new Model())->getDB();
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
                FROM productos p
                INNER JOIN categorias c ON p.categoria_id = c.id
                WHERE p.activo = 1 AND c.activo = 1 AND p.stock_actual > 0
                ORDER BY p.precio_venta ASC";
        $productos = $db->query($sql)->fetchAll(PDO::FETCH_ASSOC);

        $this->view('tienda/ofertas/index', [
            'isTienda'  => true,
            'module'    => 'tienda',
            'pageTitle' => 'Ofertas y Disponibles',
            'productos' => $productos
        ]);
        exit;
    }
}
