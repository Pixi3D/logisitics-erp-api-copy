<?php

namespace App\Models;
use App\Core\MYT_Model;

class Truck extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'unit_code',
        'plate_number',
        'truck_type',
        'or_expiry',   
        'color',
        'capacity',
        'km_per_liter',
        'status',
        'remarks',
        'added_by',
        'added_on',
        'updated_by',
        'updated_on',
        'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'truck';
        parent::__construct();    
    }

    /**
     * Get truck details, handle optional filters for search
     */
    public function get_details($truck_id = null, $unit_code = null, $plate_number = null, $status = null)
    {
        $database = \Config\Database::connect();
        $sql = <<<EOT
SELECT *
FROM truck
WHERE truck.is_deleted = 0
EOT;
        $binds = [];

        if ($truck_id) {
            $sql    .= " AND truck.id = ?";
            $binds[] = $truck_id;
        }

        if ($unit_code) {
            $sql    .= " AND truck.unit_code LIKE ?";
            $binds[] = '%' . $unit_code . '%';
        }

        if ($plate_number) {
            $sql    .= " AND truck.plate_number LIKE ?";
            $binds[] = '%' . $plate_number . '%';
        }

        if ($status) {
            $sql    .= " AND truck.status = ?";
            $binds[] = $status;
        }

        $sql .= " ORDER BY truck.unit_code ASC";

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
SELECT id, unit_code AS label, 'unit_code' AS type
FROM truck
WHERE is_deleted = 0
  AND (unit_code LIKE ? OR plate_number LIKE ? OR truck_type LIKE ?)
LIMIT 10
EOT;
        $binds = ["%$keyword%", "%$keyword%", "%$keyword%"];
        $query = $database->query($sql, $binds);
        return $query ? $query->getResultArray() : false;
    }
}