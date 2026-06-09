<?php

namespace App\Models;
use App\Core\MYT_Model;

class Driver_attachment extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'driver_id',
        'file_name',
        'file_path',
        'file_url',
        'mime',
        'added_by',
        'added_on',
        'updated_by',
        'updated_on',
        'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'driver_attachment';
        parent::__construct();
    }
}