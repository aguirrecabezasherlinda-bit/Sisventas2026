<?php
namespace App\Models\Admin;

use Core\Model;

class Usuarios extends Model
{
    protected $tabla = 'usuarios';

    public function obtenerTodos()
    {
        $sql = "SELECT u.*, r.nombre AS rol_nombre 
                FROM {$this->tabla} u 
                LEFT JOIN roles r ON u.rol_id = r.id 
                ORDER BY u.id DESC";
        return $this->db->query($sql)->fetchAll();
    }

    public function obtenerPorId($id)
    {
        $sql = "SELECT u.*, r.nombre AS rol_nombre 
                FROM {$this->tabla} u 
                LEFT JOIN roles r ON u.rol_id = r.id 
                WHERE u.id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function obtenerRoles()
    {
        $sql = "SELECT * FROM roles ORDER BY id";
        return $this->db->query($sql)->fetchAll();
    }

    public function emailExiste($email)
    {
        $sql = "SELECT id FROM {$this->tabla} WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch() !== false;
    }

    public function emailExisteEnOtro($email, $id)
    {
        $sql = "SELECT id FROM {$this->tabla} WHERE email = :email AND id != :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch() !== false;
    }

    public function crear($datos)
    {
        $sql = "INSERT INTO {$this->tabla} 
                (rol_id, nombre, apellidos, email, password_hash, telefono, activo) 
                VALUES (:rol_id, :nombre, :apellidos, :email, :password_hash, :telefono, :activo)";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':rol_id', $datos['rol_id'], \PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $datos['nombre']);
        $stmt->bindParam(':apellidos', $datos['apellidos']);
        $stmt->bindParam(':email', $datos['email']);
        $stmt->bindParam(':password_hash', $datos['password_hash']);
        $stmt->bindParam(':telefono', $datos['telefono']);
        $stmt->bindParam(':activo', $datos['activo'], \PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function actualizar($id, $datos)
    {
        $campos = [];
        $params = [];

        foreach ($datos as $campo => $valor) {
            $campos[] = "{$campo} = :{$campo}";
            $params[":{$campo}"] = $valor;
        }

        $sql = "UPDATE {$this->tabla} SET " . implode(', ', $campos) . " WHERE id = :id";
        $params[':id'] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM {$this->tabla} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, \PDO::PARAM_INT);
        return $stmt->execute();
    }
}