<?php

namespace App\Controllers\Admin;

include_once __DIR__ . '/../../models/Admin/Ventas.php';

use Core\Controller;
use App\Models\Admin\Ventas;

class VentasController extends Controller
{
    protected $ventasModel;

    public function __construct()
    {
        parent::__construct();
        $this->ventasModel = new Ventas();
    }

    public function index()
    {
        $ventas = $this->ventasModel->buscar();
        $this->view('admin/ventas/index', [
            'isAdmin'   => true,
            'ventas'    => $ventas,
            'module'    => 'admin',
            'pageTitle' => 'Ventas',
        ]);
        exit;
    }

    public function ver($id)
    {
        $venta = $this->ventasModel->ver($id);
        if (!$venta) {
            $_SESSION['flash_error'] = 'Venta no encontrada';
            header('Location: ' . BASE_URL . '/admin/ventas');
            exit;
        }
        $detalles = $this->ventasModel->verDetallePorVenta((int)$id);
        $this->view('admin/ventas/ver', [
            'isAdmin'   => true,
            'venta'     => $venta,
            'detalles'  => $detalles,
            'module'    => 'admin',
            'pageTitle' => 'Detalle de Venta',
        ]);
        exit;
    }
}
