<?php

namespace App\Models;
use App\Core\MYT_Model;

use CodeIgniter\Model;

class Api_response extends Model
{
    protected $table            = 'api_response';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'api_log_id',
        'response',
        'status',
        'responded_on',
    ];
}