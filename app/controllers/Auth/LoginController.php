<?php

namespace App\Controllers\Auth;

require_once __DIR__ . '/../../../vendor/autoload.php';

use Core\Controller;
use PDO;

class LoginController extends Controller
{

    public function __construct()
    {
        parent::__construct();
    }

    /* Formulario */
    public function index()
    {
        $this->view('auth/login', [
            'pageTitle' => 'Iniciar Sesión',
            'module'    => 'auth'
        ]);
    }

    /* POST credenciales */
    public function acceder()
    {
        $correo = $_POST['correo'] ?? '';
        $pass   = $_POST['password'] ?? '';

        $db = (new \Core\Model())->getDB();

        $sql = "SELECT * FROM usuarios WHERE email = :correo AND activo = 1 LIMIT 1";
        $stmt = $db->prepare($sql);
        $stmt->execute([':correo' => $correo]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($pass, $user['password_hash'])) {
            // guardamos el registro de session
            $llave = bin2hex(random_bytes(5));
            $token = password_hash($llave, PASSWORD_DEFAULT);

            $sql = "INSERT INTO sesiones (usuario_id, token, ip_address, user_agent, fecha_expiracion) VALUES (?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->execute([
                $user['id'],
                $llave,
                $_SERVER['REMOTE_ADDR'] ?? '',
                $_SERVER['HTTP_USER_AGENT'] ?? '',
                date('Y-m-d H:i:s', strtotime('+4 hour'))
            ]);

            $user['id_session'] = $db->lastInsertId();
            $user['token'] = $token;

            \Core\Auth::login($user);

            // Cargar rol del usuario
            $sql = "SELECT rol_id FROM usuarios WHERE id = ? ORDER BY rol_id DESC";
            $stmt = $db->prepare($sql);
            $stmt->execute([$user['id']]);
            $_SESSION['permisos_usuario'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($user['rol_id'] == 1) {
                header('Location: ' . BASE_URL . '/admin');
            } else {
                header('Location: ' . BASE_URL . '/tienda');
            }
            exit;
        }

        header('Location: ' . BASE_URL . '/login?error=1');
        exit;
    }

    public function salir()
    {
        \Core\Auth::logout();
        header('Location: ' . BASE_URL . '/login');
        exit;
    }

    public function recuperar()
    {
        $this->view('auth/recuperar', [
            'pageTitle' => 'Recuperar contraseña',
            'module'    => 'auth'
        ]);
    }

    public function resetPassword()
    {
        if (!\Core\Auth::user()) {
            header('Location: ' . BASE_URL . '/login');
            exit;
        }
        $back = $_GET['back'] ?? '/tienda';
        if ($back == '') {
            $back = '/tienda';
        }
        $id_user = base64_decode($_GET['data'] ?? '');
        if (!is_numeric($id_user) || (int)$id_user !== (int)$_SESSION['user_id']) {
            $_SESSION['flash_error'] = 'Operación no permitida.';
            header('Location: ' . BASE_URL . $back);
            exit;
        }

        $db = (new \Core\Model())->getDB();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = :id AND activo = 1 LIMIT 1");
        $stmt->execute([':id' => (int)$id_user]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $_SESSION['flash_error'] = 'Error, fallo al buscar usuario.';
            header('Location: ' . BASE_URL . $back);
            exit;
        }

        // token 24 chars (cabe en VARCHAR(30))
        $token = bin2hex(random_bytes(12));
        $upd = $db->prepare("UPDATE usuarios SET reset_password = 1, token_password = :token WHERE id = :id");
        $okTok = $upd->execute([':token' => $token, ':id' => (int)$user['id']]);

        if (!$okTok) {
            $_SESSION['flash_error'] = 'No se pudo generar el token de cambio de contraseña.';
            header('Location: ' . BASE_URL . $back);
            exit;
        }

        $data = base64_encode((string)$user['id']);
        header('Location: ' . BASE_URL . '/restablecer?data=' . urlencode($data) . '&token=' . urlencode($token));
        exit;
    }

    public function enviarRecuperacion()
    {
        $email = trim($_POST['email'] ?? '');
        if ($email == '') {
            $_SESSION['flash_error'] = 'Ingrese su correo electrónico.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $db = (new \Core\Model())->getDB();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE email = :email AND activo = 1 LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $token = bin2hex(random_bytes(12));
            $upd = $db->prepare("UPDATE usuarios SET reset_password = 1, token_password = :token WHERE id = :id");
            $upd->execute([':token' => $token, ':id' => (int)$user['id']]);
        }

        $_SESSION['flash_success'] = 'Si el correo está registrado, se ha generado la solicitud de recuperación. Contacte al administrador para completar el restablecimiento si no tiene correo SMTP configurado.';
        header('Location: ' . BASE_URL . '/recuperar');
        exit;
    }

    public function restablecer()
    {
        $token = trim($_GET['token'] ?? '');
        $data = trim($_GET['data'] ?? '');
        $id_user = base64_decode($data);

        if ($token === '' || !is_numeric($id_user)) {
            $_SESSION['flash_error'] = 'Token inválido.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $db = (new \Core\Model())->getDB();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = :id AND token_password = :token AND reset_password = 1 AND activo = 1 LIMIT 1");
        $stmt->execute([':id' => (int)$id_user, ':token' => $token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $_SESSION['flash_error'] = 'Token inválido o ya utilizado.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        $this->view('auth/restablecer', [
            'token'     => $token,
            'data'      => $data,
            'usuario'   => $user,
            'pageTitle' => 'Nueva contraseña',
            'module'    => 'auth'
        ]);
    }

    public function guardarNuevaPassword()
    {
        $token = trim($_POST['token'] ?? '');
        $data = trim($_POST['data'] ?? '');
        $id_user = base64_decode($data);
        $pass1 = trim($_POST['password'] ?? '');
        $pass2 = trim($_POST['password_confirm'] ?? '');

        if ($token == '' || $data == '' || !is_numeric($id_user) || $pass1 == '' || $pass2 == '' || $pass1 !== $pass2) {
            $_SESSION['flash_error'] = 'Revise la contraseña y la confirmación.';
            header('Location: ' . BASE_URL . '/restablecer?data=' . urlencode($data) . '&token=' . urlencode($token));
            exit;
        }

        $db = (new \Core\Model())->getDB();
        $stmt = $db->prepare("SELECT * FROM usuarios WHERE id = :id AND token_password = :token AND reset_password = 1 AND activo = 1 LIMIT 1");
        $stmt->execute([':id' => (int)$id_user, ':token' => $token]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            $_SESSION['flash_error'] = 'Token inválido o ya utilizado.';
            header('Location: ' . BASE_URL . '/recuperar');
            exit;
        }

        if (strlen($pass1) < 6) {
            $_SESSION['flash_error'] = 'La contraseña debe tener al menos 6 caracteres.';
            header('Location: ' . BASE_URL . '/restablecer?data=' . urlencode($data) . '&token=' . urlencode($token));
            exit;
        }

        $hash = password_hash($pass1, PASSWORD_BCRYPT);
        $upd = $db->prepare("UPDATE usuarios SET password_hash = :hash, reset_password = 0, token_password = '' WHERE id = :id");
        $upd->execute([':hash' => $hash, ':id' => (int)$user['id']]);

        $_SESSION['flash_success'] = 'Contraseña actualizada. Ahora puedes iniciar sesión.';
        header('Location: ' . BASE_URL . '/login');
        exit;
    }
}
