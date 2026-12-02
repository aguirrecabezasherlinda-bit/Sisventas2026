<?php

namespace App\Controllers\Admin;

use Core\Controller;
use Core\Model;

class HomeController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $db = (new Model())->getDB();

        $totalProductos  = (int) $db->query("SELECT COUNT(*) FROM productos")->fetchColumn();
        $totalCategorias = (int) $db->query("SELECT COUNT(*) FROM categorias")->fetchColumn();
        $totalClientes   = (int) $db->query("SELECT COUNT(*) FROM usuarios WHERE rol_id = 2")->fetchColumn();
        $totalUsuarios   = (int) $db->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
        $totalVentas     = (int) $db->query("SELECT COUNT(*) FROM ventas")->fetchColumn();

        $this->view('admin/index', [
            'isAdmin'         => true,
            'pageTitle'       => 'Sistema de Administración',
            'module'          => 'admin',
            'totalProductos'  => $totalProductos,
            'totalCategorias' => $totalCategorias,
            'totalClientes'   => $totalClientes,
            'totalUsuarios'   => $totalUsuarios,
            'totalVentas'     => $totalVentas,
        ]);
    }
}
