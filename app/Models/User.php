<?php

namespace App\Models;
use App\Core\MYT_Model;

class User extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'first_name',
        'last_name',
        'email',
        'password',
        'role',
        'driver_id',
        'token',    
        'token_expiry', 
        'added_by',
        'added_on',
        'updated_by',
        'updated_on',
        'is_deleted',
    ];

    public function __construct()
    {
        $this->table = 'user';
        parent::__construct();
    }

    public function get_details($user_id = null, $role = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT 
    u.id, 
    u.first_name, 
    u.last_name, 
    u.email, 
    u.role, 
    u.driver_id, 
    u.added_on, 
    u.is_deleted,
    CONCAT(d.first_name, ' ', d.last_name) AS driver_name
FROM user u
LEFT JOIN driver d ON u.driver_id = d.id
WHERE u.is_deleted = 0
EOT;
        $binds = [];
        if ($user_id) {
            $sql .= " AND u.id = ?";
            $binds[] = $user_id;
        }
        if ($role) {
            $sql .= " AND u.role = ?";
            $binds[] = $role;
        }
        $sql .= " ORDER BY u.last_name ASC, u.first_name ASC";

        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }

    public function get_details_by_email($email)
    {
        $database = \Config\Database::connect();
        $query = $database->query('SELECT * FROM user WHERE is_deleted = 0 AND email = ? LIMIT 1', [$email]);
        $result = $query ? $query->getResultArray() : [];
        return $result ? $result[0] : false;
    }

    public function get_suggestions($keyword = '')
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT id, CONCAT(first_name, ' ', last_name, ' — ', email) AS label
FROM user
WHERE is_deleted = 0
  AND (first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR role LIKE ?)
LIMIT 10
EOT;
        $binds = ["%$keyword%", "%$keyword%", "%$keyword%", "%$keyword%"];
        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }
}