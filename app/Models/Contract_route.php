<?php

namespace App\Models;
use App\Core\MYT_Model;

class Contract_route extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'contract_id', 'origin', 'destination', 'distance_km', 'remarks',
        'added_by', 'added_on', 'updated_by', 'updated_on', 'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'contract_route';
        parent::__construct();
    }

    public function get_details($route_id = null, $contract_id = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT contract_route.*, CONCAT(customer.first_name, ' ', customer.last_name) AS contract_name
FROM contract_route
LEFT JOIN contract ON contract.id = contract_route.contract_id
LEFT JOIN customer ON customer.id = contract.customer_id
WHERE contract_route.is_deleted = 0
EOT;
        $binds = [];
        if ($route_id) {
            $sql .= " AND contract_route.id = ?";
            $binds[] = $route_id;
        }
        if ($contract_id) {
            $sql .= " AND contract_route.contract_id = ?";
            $binds[] = $contract_id;
        }
        $sql .= " ORDER BY contract_route.id ASC";

        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }
}