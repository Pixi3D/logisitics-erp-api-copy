<?php

namespace App\Models;
use App\Core\MYT_Model;

class Contract_billing_payment extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'billing_id', 'payment_date', 'payment_method', 'amount', 'reference_number',
        'check_number', 'check_date', 'bank_name', 'deposit_date', 'deposited_to',
        'deposited_to_bank_id', 'transfer_date', 'remarks', 'added_by', 'added_on',
        'updated_by', 'updated_on', 'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'contract_billing_payment';
        parent::__construct();
    }

    public function get_details($payment_id = null, $filters = [])
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT contract_billing_payment.*,
    contract_billing.billing_number, contract_billing.grand_total, contract.contract_number,
    COALESCE(NULLIF(customer.trade_name, ''), CONCAT(customer.first_name, ' ', customer.last_name)) AS customer_name
FROM contract_billing_payment
LEFT JOIN contract_billing ON contract_billing.id = contract_billing_payment.billing_id
LEFT JOIN contract ON contract.id = contract_billing.contract_id
LEFT JOIN customer ON customer.id = contract_billing.customer_id
WHERE contract_billing_payment.is_deleted = 0
EOT;
        $binds = [];
        if ($payment_id) {
            $sql .= " AND contract_billing_payment.id = ?";
            $binds[] = $payment_id;
        }
        if (!empty($filters['billing_id'])) {
            $sql .= " AND contract_billing_payment.billing_id = ?";
            $binds[] = $filters['billing_id'];
        }
        if (!empty($filters['payment_method'])) {
            $sql .= " AND contract_billing_payment.payment_method = ?";
            $binds[] = $filters['payment_method'];
        }
        if (!empty($filters['date_from'])) {
            $sql .= " AND contract_billing_payment.payment_date >= ?";
            $binds[] = $filters['date_from'];
        }
        if (!empty($filters['date_to'])) {
            $sql .= " AND contract_billing_payment.payment_date <= ?";
            $binds[] = $filters['date_to'];
        }
        if (!empty($filters['customer_id'])) {
            $sql .= " AND customer.id = ?";
            $binds[] = $filters['customer_id'];
        }

        $sql .= " ORDER BY contract_billing_payment.payment_date DESC";
        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }

    public function get_total_paid($billing_id)
    {
        $database = \Config\Database::connect();
        $query = $database->query("SELECT COALESCE(SUM(amount), 0) AS total_paid FROM contract_billing_payment WHERE billing_id = ? AND is_deleted = 0", [$billing_id]);
        return $query ? (float) $query->getRowArray()['total_paid'] : 0;
    }
}