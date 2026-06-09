<?php

namespace App\Models;
use App\Core\MYT_Model;

class Helper extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'birthdate',
        'gender',
        'civil_status',
        'nationality',
        'religion',
        'email',
        'contact_number',
        'address',
        'emergency_contact_name',
        'emergency_contact_number',
        'emergency_contact_relationship',
        'emergency_contact_address',
        'sss_number',
        'pagibig_number',
        'philhealth_number',
        'tin_number',
        'status',
        'added_by',
        'added_on',
        'updated_by',
        'updated_on',
        'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'helper';
        parent::__construct();
    }

    /**
     * Get helper details, optionally filtered by ID
     */
    public function get_details($helper_id = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT *
FROM helper
WHERE helper.is_deleted = 0
EOT;
        $binds = [];

        if ($helper_id) {
            $sql    .= " AND helper.id = ?";
            $binds[] = $helper_id;
        }

        $sql .= " ORDER BY helper.last_name ASC, helper.first_name ASC";

        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }

    /**
     * Search helpers
     */
    public function search($name = null, $status = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT *
FROM helper
WHERE helper.is_deleted = 0
EOT;
        $binds = [];

        if ($name) {
            $sql    .= " AND CONCAT(helper.first_name, ' ', helper.last_name) LIKE ?";
            $binds[] = '%' . $name . '%';
        }

        if ($status) {
            $sql    .= " AND helper.status = ?";
            $binds[] = $status;
        }

        $sql .= " ORDER BY helper.last_name ASC, helper.first_name ASC";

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
SELECT id, CONCAT(first_name, ' ', last_name) AS label
FROM helper
WHERE is_deleted = 0
  AND (first_name LIKE ? OR last_name LIKE ? OR contact_number LIKE ?)
LIMIT 10
EOT;
        $binds = ["%$keyword%", "%$keyword%", "%$keyword%"];
        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }
}