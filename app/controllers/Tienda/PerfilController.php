<?php

namespace App\Controllers\Tienda;

use Core\Controller;
use Core\Model;
use PDO;

class PerfilController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $db = (new Model())->getDB();
        $userId = (int)($_SESSION['user_id'] ?? 0);

        $stmt = $db->prepare("SELECT u.*, r.nombre AS rol_nombre
                              FROM usuarios u
                              LEFT JOIN roles r ON u.rol_id = r.id
                              WHERE u.id = :id LIMIT 1");
        $stmt->execute([':id' => $userId]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            header('Location: ' . BASE_URL . '/logout');
            exit;
        }

        $stmtVentas = $db->prepare("SELECT * FROM ventas WHERE usuario_id = :id ORDER BY id DESC");
        $stmtVentas->execute([':id' => $userId]);
        $ventas = $stmtVentas->fetchAll(PDO::FETCH_ASSOC);

        $isAdminView = \Core\Auth::esAdmin();

        $this->view('tienda/perfil/index', [
            'isAdmin'   => $isAdminView,
            'isTienda'  => !$isAdminView,
            'module'    => $isAdminView ? 'admin' : 'tienda',
            'pageTitle' => 'Mi Perfil',
            'usuario'   => $usuario,
            'ventas'    => $ventas
        ]);
        exit;
    }

    public function actualizar()
    {
        $db = (new Model())->getDB();
        $userId = (int)($_SESSION['user_id'] ?? 0);
        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');

        if ($nombre === '' || $apellidos === '' || $email === '') {
            $_SESSION['flash_error'] = 'Nombre, apellidos y correo son obligatorios';
            header('Location: ' . BASE_URL . '/perfil');
            exit;
        }

        try {
            $stmt = $db->prepare("UPDATE usuarios SET nombre = :nombre, apellidos = :apellidos, email = :email, telefono = :telefono WHERE id = :id");
            $ok = $stmt->execute([
                ':nombre'    => $nombre,
                ':apellidos' => $apellidos,
                ':email'     => $email,
                ':telefono'  => $telefono,
                ':id'        => $userId
            ]);
            if ($ok) {
                $_SESSION['user_name'] = $nombre . ' ' . $apellidos;
                $_SESSION['flash_success'] = 'Perfil actualizado correctamente';
            } else {
                $_SESSION['flash_error'] = 'Error al actualizar el perfil';
            }
        } catch (\PDOException $e) {
            $_SESSION['flash_error'] = 'Error al actualizar el perfil (verifique que el correo no esté en uso)';
        }

        header('Location: ' . BASE_URL . '/perfil');
        exit;
    }
}
