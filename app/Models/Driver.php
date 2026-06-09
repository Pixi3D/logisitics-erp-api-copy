<?php

namespace App\Models;
use App\Core\MYT_Model;

class Driver extends MYT_Model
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
        'license_number',
        'license_expiry',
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
        $this->table = 'driver';
        parent::__construct();
    }

    /**
     * Get driver details, handle optional filters for search
     */
    public function get_details($driver_id = null, $name = null, $license_number = null, $status = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT *
FROM driver
WHERE driver.is_deleted = 0
EOT;
        $binds = [];

        if ($driver_id) {
            $sql    .= " AND driver.id = ?";
            $binds[] = $driver_id;
        }

        if ($name) {
            $sql    .= " AND CONCAT(driver.first_name, ' ', driver.last_name) LIKE ?";
            $binds[] = '%' . $name . '%';
        }

        if ($license_number) {
            $sql    .= " AND driver.license_number LIKE ?";
            $binds[] = '%' . $license_number . '%';
        }

        if ($status) {
            $sql    .= " AND driver.status = ?";
            $binds[] = $status;
        }

        $sql .= " ORDER BY driver.last_name ASC, driver.first_name ASC";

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
SELECT id, CONCAT(first_name, ' ', last_name, ' — ', COALESCE(license_number, '')) AS label
FROM driver
WHERE is_deleted = 0
  AND (first_name LIKE ? OR last_name LIKE ? OR license_number LIKE ?)
LIMIT 10
EOT;
        $binds = ["%$keyword%", "%$keyword%", "%$keyword%"];
        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }
}