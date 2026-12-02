<?php
namespace App\Models\Admin;

use Core\Model;
use PDO;

class Ventas extends Model
{
    protected $table = 'ventas';
    protected $table_detalle = 'detalle_ventas';

    public function ver_detalle_ventas_Id_producto(int $id)
    {
        $sql = "SELECT * FROM {$this->table_detalle} WHERE producto_id = :id";
        $params = [':id' => $id];
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ver_ventas_Id_usuario(int $id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE usuario_id = :id";
        $params = [':id' => $id];
        $preparado = self::$db->prepare($sql);
        $preparado->execute($params);
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar()
    {
        $sql = "SELECT v.*, CONCAT(u.nombre, ' ', u.apellidos) AS cliente_nombre, u.email AS cliente_email
                FROM {$this->table} v
                LEFT JOIN usuarios u ON v.usuario_id = u.id
                ORDER BY v.id DESC";
        $preparado = self::$db->prepare($sql);
        $preparado->execute();
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }

    public function ver($id)
    {
        $sql = "SELECT v.*, CONCAT(u.nombre, ' ', u.apellidos) AS cliente_nombre, u.email AS cliente_email
                FROM {$this->table} v
                LEFT JOIN usuarios u ON v.usuario_id = u.id
                WHERE v.id = :id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute([':id' => (int)$id]);
        return $preparado->fetch(PDO::FETCH_ASSOC);
    }

    public function verDetallePorVenta(int $ventaId)
    {
        $cols = self::$db->query("SHOW COLUMNS FROM {$this->table_detalle}")->fetchAll(PDO::FETCH_COLUMN);
        $fkCol = null;
        foreach ($cols as $col) {
            if (stripos($col, 'venta') !== false) {
                $fkCol = $col;
                break;
            }
        }
        if (!$fkCol) {
            return [];
        }
        $sql = "SELECT d.*, p.nombre AS producto_nombre, p.codigo_sku
                FROM {$this->table_detalle} d
                LEFT JOIN productos p ON d.producto_id = p.id
                WHERE d.`{$fkCol}` = :id";
        $preparado = self::$db->prepare($sql);
        $preparado->execute([':id' => $ventaId]);
        return $preparado->fetchAll(PDO::FETCH_ASSOC);
    }
}
