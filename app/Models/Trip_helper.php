<?php

namespace App\Models;
use App\Core\MYT_Model;

class Trip_helper extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'trip_id', 'helper_id', 'added_by', 'added_on', 'updated_by', 'updated_on', 'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'trip_helper';
        parent::__construct();
    }

    public function get_by_trip_id($trip_id)
    {
        $database = \Config\Database::connect();
        $query = $database->query("SELECT trip_helper.*, CONCAT(helper.first_name, ' ', helper.last_name) AS helper_name, helper.contact_number FROM trip_helper LEFT JOIN helper ON helper.id = trip_helper.helper_id WHERE trip_helper.trip_id = ? AND trip_helper.is_deleted = 0", [$trip_id]);
        return $query ? $query->getResultArray() : false;
    }
}