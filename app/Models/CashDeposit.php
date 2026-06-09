<?php

namespace App\Models;
use App\Core\MYT_Model;

class CashDeposit extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'deposit_date',
        'bank_id',
        'total_amount',
        'remarks',
        'is_deleted',
        'added_by',
        'added_on',
        'updated_by',
        'updated_on',
    ];

    public function __construct()
    {
        $this->table = 'cash_deposit';
        parent::__construct();
    }

    public function get_details($deposit_id = null, $filters = [])
    {
        $database = \Config\Database::connect();
        $where    = ["cd.is_deleted = 0"];
        $params   = [];

        if ($deposit_id) {
            $where[]  = "cd.id = ?";
            $params[] = $deposit_id;
        }
        if (!empty($filters['bank_id'])) {
            $where[]  = "cd.bank_id = ?";
            $params[] = $filters['bank_id'];
        }
        if (!empty($filters['customer_id'])) {
            // Joins required for customer filtering
            $where[]  = "EXISTS (SELECT 1 FROM cash_deposit_payment cdp JOIN contract_billing_payment cbp ON cbp.id = cdp.payment_id JOIN contract_billing cb ON cb.id = cbp.billing_id WHERE cdp.cash_deposit_id = cd.id AND cb.customer_id = ?)";
            $params[] = $filters['customer_id'];
        }
        if (!empty($filters['date_from'])) {
            $where[]  = "cd.deposit_date >= ?";
            $params[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $where[]  = "cd.deposit_date <= ?";
            $params[] = $filters['date_to'];
        }

        $where_clause = implode(' AND ', $where);

        $sql = <<<EOT
SELECT DISTINCT cd.*, b.bank_name, b.account_name, b.account_number,
    CONCAT(u.first_name, ' ', u.last_name) AS deposited_by
FROM cash_deposit cd
LEFT JOIN bank b ON b.id = cd.bank_id
LEFT JOIN user u ON u.id = cd.added_by
WHERE $where_clause
ORDER BY cd.deposit_date DESC
EOT;
        $query = $database->query($sql, $params);
        return $query ? $query->getResultArray() : false;
    }

    public function get_deposit_payments($deposit_id)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT 
    cbp.id AS payment_id,
    cbp.payment_date,
    cbp.amount,
    cbp.remarks AS payment_remarks,
    cb.billing_number,
    cb.id AS billing_id,
    c.id AS customer_id,
    c.trade_name AS customer_name,
    con.contract_number
FROM cash_deposit_payment cdp
LEFT JOIN contract_billing_payment cbp ON cbp.id = cdp.payment_id
LEFT JOIN contract_billing cb ON cb.id = cbp.billing_id
LEFT JOIN customer c ON c.id = cb.customer_id
LEFT JOIN contract con ON con.id = cb.contract_id
WHERE cdp.cash_deposit_id = ?
  AND cbp.is_deleted = 0
ORDER BY cbp.payment_date ASC
EOT;
        $query = $database->query($sql, [$deposit_id]);
        return $query ? $query->getResultArray() : false;
    }

    public function get_undeposited_payments()
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT 
    cbp.id,
    cbp.billing_id,
    cbp.payment_date,
    cbp.amount,
    cbp.remarks,
    cb.billing_number,
    c.id AS customer_id,
    c.trade_name AS customer_name
FROM contract_billing_payment cbp
LEFT JOIN contract_billing cb ON cb.id = cbp.billing_id
LEFT JOIN customer c ON c.id = cb.customer_id
WHERE cbp.payment_method = 'cash'
  AND cbp.cash_deposit_id IS NULL
  AND cbp.is_deleted = 0
ORDER BY cbp.payment_date ASC
EOT;
        $query = $database->query($sql);
        return $query ? $query->getResultArray() : false;
    }
}