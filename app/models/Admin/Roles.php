<?php
namespace App\Models\Admin;

use Core\Model;
use PDO;

class Roles extends Model
{
    protected $table = 'roles';

    public function roles_select()
    {
        $sql = "SELECT id, nombre FROM {$this->table} ORDER BY id ASC";
        $stmt = self::$db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerRoles()
    {
        return $this->roles_select();
    }
}
