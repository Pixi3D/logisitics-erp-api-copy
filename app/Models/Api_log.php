<?php

namespace App\Models;
use App\Core\MYT_Model;

use CodeIgniter\Model;

class Api_log extends Model
{
    protected $table            = 'api_log';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'controller',
        'method',
        'ip_address',
        'signature',
        'latitude',
        'longitude',
        'data_received',
        'requested_by',
        'requested_on',
    ];
}