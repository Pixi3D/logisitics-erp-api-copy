<?php

namespace App\Models;
use App\Core\MYT_Model;

class Contract_billing_payment_attachment extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields    = [
        'payment_id', 'file_name', 'file_path', 'file_url', 'mime',
        'added_by', 'added_on', 'updated_by', 'updated_on', 'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'contract_billing_payment_attachment';
        parent::__construct();
    }
}