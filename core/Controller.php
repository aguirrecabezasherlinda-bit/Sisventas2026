<?php

namespace Core;

use Core\Auth;
use Core\Model;

// 1. Movemos la función fuera de la clase para evitar errores de re-declaración
if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle)
    {
        return strpos($haystack, $needle) === 0;
    }
}

class Controller
{
    public function __construct()
    {
        Auth::start();

        // Rutas públicas exactas (login, recuperación, etc.)
        $allowedNoAuth = ['logout', 'login', 'login/acceder', 'recuperar', 'restablecer'];

        $current = $_GET['url'] ?? '';

        // 2. Lógica de enrutamiento: Identificamos si es tienda o auth
        $isAuthRoute = str_starts_with(static::class, 'App\Controllers\Auth');
        $isTiendaRoute = str_starts_with($current, 'tienda'); // <-- Esto hace pública TODA la tienda

        $isRutaPublica = in_array($current, $allowedNoAuth) || $isTiendaRoute || $isAuthRoute;
        $isUserLogged = Auth::user() !== null;

        // 3. Proteger las rutas privadas (Módulo de Administración / Perfil)
        if (!$isRutaPublica) {
            if (!$isUserLogged || !Auth::validarSesion()) {
                header('Location: ' . BASE_URL . '/login');
                exit;
            }
        }

        // 4. Si es ruta de Administración, verificar que tenga rol Administrador
        $isAdminRoute = str_starts_with(static::class, 'App\Controllers\Admin');
        if ($isAdminRoute && !Auth::esAdmin()) {
            $_SESSION['flash_error'] = 'No tienes permisos para acceder al panel de administración.';
            header('Location: ' . BASE_URL . '/tienda');
            exit;
        }
    }

    public function modelo($modelo)
    {
        $modelo = str_replace('/', '\\', $modelo);
        $clase = "App\\Models\\" . $modelo;
        return new $clase();
    }

    /**
     * Cargar una vista y pasarle datos (array keys = variables)
     */
    public function view(string $view, array $data = [])
    {
        extract($data);
        require __DIR__ . '/../app/views/' . $view . '.php';
    }
}
