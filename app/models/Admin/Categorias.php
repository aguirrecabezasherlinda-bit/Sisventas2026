<?php
namespace App\Models\Admin;

use Core\Model;
use PDO;

class Categorias extends Model
{
    protected $table = 'categorias';

    public function guardar($data)
    {
        if (!empty($data['id'])) {
            $sql = "UPDATE {$this->table} SET nombre = :nombre, descripcion = :descripcion, activo = :activo WHERE id = :id";
            $params = [
                ':nombre'      => $data['nombre'],
                ':descripcion' => $data['descripcion'],
                ':activo'      => isset($data['activo']) ? (int)$data['activo'] : 1,
                ':id'          => (int)$data['id']
            ];
        } else {
            $sql = "INSERT INTO {$this->table} (nombre, descripcion) VALUES (:nombre, :descripcion)";
            $params = [
                ':nombre'      => $data['nombre'],
                ':descripcion' => $data['descripcion']
            ];
        }
        $stmt = self::$db->prepare($sql);
        return $stmt->execute($params);
    }

    public function ver($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function tieneProductos($id)
    {
        $sql = "SELECT id FROM productos WHERE categoria_id = :id LIMIT 1";
        $stmt = self::$db->prepare($sql);
        $stmt->execute([':id' => (int)$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function eliminar($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = self::$db->prepare($sql);
        return $stmt->execute([':id' => (int)$id]);
    }

    public function obtenerCategorias($start, $length, $orderColumnIndex, $orderDir, $filters)
    {
        $columns = ['id', 'nombre', 'descripcion', 'activo'];
        $orderColumn = $columns[$orderColumnIndex] ?? 'nombre';
        $orderDir = strtolower($orderDir) === 'desc' ? 'DESC' : 'ASC';

        $sql = "SELECT id, nombre, descripcion, CASE WHEN activo = 1 THEN 'Activo' ELSE 'Inactivo' END AS estado_text FROM {$this->table} ORDER BY {$orderColumn} {$orderDir} LIMIT :start, :length";
        $stmt = self::$db->prepare($sql);
        $stmt->bindValue(':start', (int)$start, PDO::PARAM_INT);
        $stmt->bindValue(':length', (int)$length, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $total = (int) self::$db->query("SELECT COUNT(*) FROM {$this->table}")->fetchColumn();
        return ['data' => $data, 'total' => $total];
    }

    public function categorias_select()
    {
        // Obtener todas las categorías activas
        $sql = "SELECT id, nombre FROM {$this->table} WHERE activo = 1";
        // Preparar y ejecutar la consulta
        $stmt = self::$db->prepare($sql);
        $stmt->execute();
        // Devolver los resultados como un array asociativo
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
