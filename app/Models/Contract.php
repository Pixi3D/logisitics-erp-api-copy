<?php

namespace App\Models;
use App\Core\MYT_Model;

class Contract extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'contract_number', 'date_signed', 'authorized_representative', 'payment_terms',
        'customer_id', 'monthly_rate', 'included_trips', 'excess_trip_charge',
        'fuel_price_per_liter', 'km_per_liter', 'start_date', 'end_date', 'status',
        'remarks', 'added_by', 'added_on', 'updated_by', 'updated_on', 'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'contract';
        parent::__construct();
    }

    public function get_details($contract_id = null, $customer_id = null, $status = null, $date_from = null, $date_to = null, $active_on_date = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT contract.*,
    IFNULL(customer.trade_name, CONCAT(customer.first_name, ' ', customer.last_name)) AS customer_name,
    CONCAT(cc.first_name, ' ', cc.last_name) AS authorized_signatory,
    CASE
        WHEN contract.status = 'terminated' THEN 'terminated'
        WHEN contract.end_date IS NOT NULL AND contract.end_date < CURDATE() THEN 'expired'
        ELSE contract.status
    END AS computed_status
FROM contract
LEFT JOIN customer ON customer.id = contract.customer_id
LEFT JOIN (
    SELECT customer_id, first_name, last_name
    FROM customer_contact
    WHERE role = 'Authorized Signatory' AND is_deleted = 0
      AND id IN (
          SELECT MAX(id) FROM customer_contact WHERE role = 'Authorized Signatory' AND is_deleted = 0 GROUP BY customer_id
      )
) cc ON cc.customer_id = customer.id
WHERE contract.is_deleted = 0
EOT;
        $binds = [];

        if ($contract_id) {
            $sql    .= " AND contract.id = ?";
            $binds[] = $contract_id;
        }
        if ($customer_id) {
            $sql    .= " AND contract.customer_id = ?";
            $binds[] = $customer_id;
        }
        if ($status === 'expired') {
            $sql .= " AND contract.end_date IS NOT NULL AND contract.end_date < CURDATE()";
        } elseif ($status === 'terminated') {
            $sql .= " AND contract.status = 'terminated'";
        } elseif ($status === 'active') {
            $sql .= " AND contract.status = 'active' AND (contract.end_date IS NULL OR contract.end_date >= CURDATE())";
        } elseif ($status) {
            $sql    .= " AND contract.status = ?";
            $binds[] = $status;
        }
        if ($date_from) {
            $sql    .= " AND contract.start_date >= ?";
            $binds[] = $date_from;
        }
        if ($date_to) {
            $sql    .= " AND contract.start_date <= ?";
            $binds[] = $date_to;
        }
        if ($active_on_date) {
            $sql    .= " AND contract.status = 'active' AND contract.start_date <= ? AND (contract.end_date IS NULL OR contract.end_date >= ?)";
            $binds[] = $active_on_date;
            $binds[] = $active_on_date;
        }

        $sql .= " ORDER BY contract.added_on DESC";
        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }

    public function has_open_billings($contract_id)
    {
        $database = \Config\Database::connect();
        $sql = "SELECT COUNT(*) AS open_count FROM contract_billing WHERE contract_id = ? AND status = 'open_bill' AND is_deleted = 0";
        $query = $database->query($sql, [$contract_id]);
        $row   = $query ? $query->getRowArray() : null;
        return $row && (int) $row['open_count'] > 0;
    }
}