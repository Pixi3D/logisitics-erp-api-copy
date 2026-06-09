<?php

namespace App\Models;
use App\Core\MYT_Model;

class Customer extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'first_name', 'last_name',
        'trade_name', 'bir_name',
        'business_type',                     
        'trade_address',
        'trade_region', 'trade_province',         
        'trade_city', 'trade_barangay',           
        'trade_street',                           
        'bir_address',
        'bir_region', 'bir_province',             
        'bir_city', 'bir_barangay',               
        'bir_street',                             
        'tin', 'term', 'credit_limit', 'credit_balance',
        'vat_type', 'bir_2307',
        'contact_person', 'contact_number',
        'email', 'address',
        'added_by', 'added_on',
        'updated_by', 'updated_on',
        'is_deleted',
    ];

    public function __construct()
    {
        $this->table = 'customer';
        parent::__construct();
    }

    /**
     * Get customer details, handle optional filters for search
     */
    public function get_details($customer_id = null, $name = null, $status = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT *
FROM customer
WHERE customer.is_deleted = 0
EOT;
        $binds = [];

        if ($customer_id) {
            $sql    .= " AND customer.id = ?";
            $binds[] = $customer_id;
        }

        if ($name) {
            $sql .= " AND (customer.first_name LIKE ? OR customer.last_name LIKE ?)";
            $binds[] = '%' . $name . '%';
            $binds[] = '%' . $name . '%';
        }

        if ($status) {
            $sql    .= " AND customer.status = ?";
            $binds[] = $status;
        }

        $sql .= " ORDER BY customer.last_name ASC";

        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }

    /**
     * Get suggestions for typeahead/search
     */
    public function get_suggestions($keyword = '')
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT id, CONCAT(first_name, ' ', last_name, IFNULL(CONCAT(' — ', trade_name), '')) AS label
FROM customer
WHERE is_deleted = 0
  AND (first_name LIKE ? OR last_name LIKE ? OR trade_name LIKE ? OR tin LIKE ?)
LIMIT 10
EOT;
        $binds = ["%$keyword%", "%$keyword%", "%$keyword%", "%$keyword%"];
        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }
}