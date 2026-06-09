<?php

namespace App\Models;
use App\Core\MYT_Model;

class Customer_contact extends MYT_Model
{
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $allowedFields = [
        'customer_id', 'first_name', 'middle_name', 'last_name', 'suffix',
        'contact_number', 'email', 'role', 'position',
        'added_by', 'added_on', 'updated_by', 'updated_on', 'is_deleted'
    ];

    public function __construct()
    {
        $this->table = 'customer_contact';
        parent::__construct();
    }
}