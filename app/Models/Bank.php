<?php

namespace App\Models;
use App\Core\MYT_Model;

class Bank extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'bank_name',
        'account_name',
        'account_number',
        'beginning_bal',
        'current_bal',
        'is_deleted',
        'added_by',
        'added_on',
        'updated_by',
        'updated_on',
    ];

    public function __construct()
    {
        $this->table = 'bank';
        parent::__construct();
    }

    public function get_details($bank_id = null, $bank_name = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT *
FROM bank
WHERE is_deleted = 0
EOT;
        $binds = [];

        if ($bank_id) {
            $sql .= " AND id = ?";
            $binds[] = $bank_id;
        }

        if ($bank_name) {
            $sql .= " AND bank_name LIKE ?";
            $binds[] = '%' . $bank_name . '%';
        }

        $sql .= " ORDER BY bank_name ASC";
        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }
}