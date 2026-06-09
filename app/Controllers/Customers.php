<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Customer;
use App\Models\Customer_contact;
use App\Models\Customer_attachment;

class Customers extends MYT_Controller
{
    protected $customer;
    protected $customer_contact;
    protected $customer_attachment;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->customer            = new Customer();
        $this->customer_contact    = new Customer_contact();
        $this->customer_attachment = new Customer_attachment();
        $this->db                  = \Config\Database::connect();
    }

    /**
     * Get customers (handles all, search, and details)
     */
    public function get()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $customer_id = $this->payload['customer_id'] ?? null;
        $name        = $this->payload['name']        ?? null;
        $status      = $this->payload['status']      ?? null;

        $customers = $this->customer->get_details($customer_id, $name, $status) ?: [];

        // If fetching specific details, append the contacts
        if ($customer_id && !empty($customers)) {
            $contacts = $this->customer_contact->select('', ['customer_id' => $customer_id, 'is_deleted' => 0]) ?: [];
            $customers[0]['contacts'] = $contacts;
        }

        if (!$customers) {
            $response_status = FAIL_NOT_FOUND;
            $response = ['No customers found.'];
        } else {
            $response_status = SUCCESS;
            $response = ['data' => $customer_id ? $customers[0] : $customers];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Create customer
     */
    public function create()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $this->db->transBegin();

        if (!$customer_id = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to add customer.'];
        } elseif (!$this->_process_contacts($customer_id)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Customer created but failed to save contacts.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($customer_id, 'assets/customers/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'customer_id' => $customer_id,
                'message'     => 'Customer added successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt create
     */
    private function _attempt_create()
    {
        $contacts_payload = $this->payload['contacts'] ?? [];
        $contacts         = is_string($contacts_payload) ? json_decode($contacts_payload, true) : $contacts_payload;
        $primary          = $contacts[0] ?? [];

        $values = [
            'first_name'     => $primary['first_name']    ?? '',
            'last_name'      => $primary['last_name']     ?? '',
            'trade_name'     => $this->payload['trade_name']     ?? null,
            'bir_name'       => $this->payload['bir_name']       ?? null,
            'business_type'  => $this->payload['business_type']  ?? null,
            'bir_address'    => $this->payload['bir_address']    ?? null,
            'bir_region'     => $this->payload['bir_region']     ?? null,
            'bir_province'   => $this->payload['bir_province']   ?? null,
            'bir_city'       => $this->payload['bir_city']       ?? null,
            'bir_barangay'   => $this->payload['bir_barangay']   ?? null,
            'bir_street'     => $this->payload['bir_street']     ?? null,
            'trade_address'  => $this->payload['trade_address']  ?? null,
            'trade_region'   => $this->payload['trade_region']   ?? null,
            'trade_province' => $this->payload['trade_province'] ?? null,
            'trade_city'     => $this->payload['trade_city']     ?? null,
            'trade_barangay' => $this->payload['trade_barangay'] ?? null,
            'trade_street'   => $this->payload['trade_street']   ?? null,
            'tin'            => $this->payload['tin']            ?? null,
            'term'           => $this->payload['term']           ?? 0,
            'credit_limit'   => $this->payload['credit_limit']   ?? 0,
            'credit_balance' => $this->payload['credit_limit']   ?? 0, // Initial balance matches limit based on old logic
            'vat_type'       => $this->payload['vat_type']       ?? null,
            'bir_2307'       => $this->payload['bir_2307']       ?? null,
            'contact_person' => $primary['role']                 ?? null,
            'contact_number' => $primary['number']               ?? null,
            'email'          => $this->payload['email']          ?? null,
            'address'        => $this->payload['address']        ?? null,
            'added_by'       => $this->payload['requester'],
            'added_on'       => date('Y-m-d H:i:s'),
        ];

        if (!$customer_id = $this->customer->insert($values)) {
            $this->error_message = $this->customer->error();
            return false;
        }

        return $customer_id;
    }

    /**
     * Update customer
     */
    public function update()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $customer_id = $this->payload['customer_id'] ?? $this->payload['id'];
        $where       = ['id' => $customer_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$customer = $this->customer->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response = ['Customer not found.'];
        } elseif (!$this->_attempt_update($customer)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to update customer.'];
        } elseif (!$this->_process_contacts($customer_id, true)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Customer updated but failed to save contacts.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($customer_id, 'assets/customers/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'customer_id' => $customer_id,
                'message'     => 'Customer updated successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt update
     */
    protected function _attempt_update($customer)
    {
        $contacts_payload = $this->payload['contacts'] ?? [];
        $contacts         = is_string($contacts_payload) ? json_decode($contacts_payload, true) : $contacts_payload;
        $primary          = $contacts[0] ?? [];

        $values = [
            'first_name'     => $primary['first_name']    ?? '',
            'last_name'      => $primary['last_name']     ?? '',
            'trade_name'     => $this->payload['trade_name']     ?? null,
            'bir_name'       => $this->payload['bir_name']       ?? null,
            'business_type'  => $this->payload['business_type']  ?? null,
            'bir_address'    => $this->payload['bir_address']    ?? null,
            'bir_region'     => $this->payload['bir_region']     ?? null,
            'bir_province'   => $this->payload['bir_province']   ?? null,
            'bir_city'       => $this->payload['bir_city']       ?? null,
            'bir_barangay'   => $this->payload['bir_barangay']   ?? null,
            'bir_street'     => $this->payload['bir_street']     ?? null,
            'trade_address'  => $this->payload['trade_address']  ?? null,
            'trade_region'   => $this->payload['trade_region']   ?? null,
            'trade_province' => $this->payload['trade_province'] ?? null,
            'trade_city'     => $this->payload['trade_city']     ?? null,
            'trade_barangay' => $this->payload['trade_barangay'] ?? null,
            'trade_street'   => $this->payload['trade_street']   ?? null,
            'tin'            => $this->payload['tin']            ?? null,
            'term'           => $this->payload['term']           ?? 0,
            'credit_limit'   => $this->payload['credit_limit']   ?? 0,
            'vat_type'       => $this->payload['vat_type']       ?? null,
            'bir_2307'       => $this->payload['bir_2307']       ?? null,
            'contact_person' => $primary['role']                 ?? null,
            'contact_number' => $primary['number']               ?? null,
            'email'          => $this->payload['email']          ?? null,
            'address'        => $this->payload['address']        ?? null,
            'updated_by'     => $this->payload['requester'],
            'updated_on'     => date('Y-m-d H:i:s'),
        ];

        $where = ['id' => $customer->id];

        if (!$this->customer->update($where, $values)) {
            $this->error_message = $this->customer->error();
            return false;
        }

        return true;
    }

    /**
     * Process Contacts (Handles both Create and Update loops)
     */
    private function _process_contacts($customer_id, $is_update = false)
    {
        $contacts_payload = $this->payload['contacts'] ?? [];
        $contacts         = is_string($contacts_payload) ? json_decode($contacts_payload, true) : $contacts_payload;

        if (!is_array($contacts)) return true; // Nothing to process

        // If updating, soft-delete existing contacts first
        if ($is_update) {
            $delete_values = [
                'is_deleted' => 1,
                'updated_by' => $this->payload['requester'],
                'updated_on' => date('Y-m-d H:i:s')
            ];
            $this->customer_contact->update(['customer_id' => $customer_id], $delete_values);
        }

        foreach ($contacts as $contact) {
            if (empty($contact['first_name']) && empty($contact['last_name'])) {
                continue;
            }

            $contact_data = [
                'customer_id'    => $customer_id,
                'first_name'     => $contact['first_name']   ?? '',
                'middle_name'    => $contact['middle_name']  ?? null,
                'last_name'      => $contact['last_name']    ?? '',
                'suffix'         => $contact['suffix']       ?? null,
                'contact_number' => $contact['number']       ?? null,
                'email'          => $contact['email']        ?? null,
                'position'       => $contact['position']     ?? null,
                'role'           => ($contact['role'] ?? '') === 'Others'
                                        ? ($contact['other_role'] ?? 'Others')
                                        : ($contact['role'] ?? null),
                'added_by'       => $this->payload['requester'],
                'added_on'       => date('Y-m-d H:i:s'),
            ];

            if (!$this->customer_contact->insert($contact_data)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Delete customer
     */
    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $customer_id = $this->payload['customer_id'];
        $where       = ['id' => $customer_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$customer = $this->customer->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response = ['Customer not found.'];
        } elseif (!$this->_attempt_delete($customer_id)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to delete customer.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = ['message' => 'Customer deleted successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt delete
     */
    protected function _attempt_delete($customer_id)
    {
        $where  = ['id' => $customer_id];
        $values = [
            'is_deleted' => 1,
            'updated_by' => $this->payload['requester'],
            'updated_on' => date('Y-m-d H:i:s'),
        ];

        if (!$this->customer->update($where, $values)) {
            $this->error_message = $this->customer->error();
            return false;
        }

        return true;
    }

    /**
     * Upload attachments
     */
    public function _upload_attachments($customer_id, $path)
    {
        $files     = $this->request->getFileMultiple('attachments');
        $file_path = $path . $customer_id;

        if (empty($files)) {
            return false;
        }

        $dir = $file_path . '/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
            write_file($dir . 'index.html', 'Directory access is forbidden.');
        }

        foreach ($files as $file) {
            if (!$file->isValid() || $file->hasMoved()) {
                continue;
            }

            $client_name = $file->getClientName();
            $mime_type   = $file->getMimeType();
            $where       = ['customer_id' => $customer_id, 'file_name' => $client_name, 'is_deleted' => 0];

            if (empty($this->customer_attachment->select('', $where))) {
                $new_name = $file->getRandomName();
                $file->move($dir, $new_name);

                $data = [
                    'customer_id' => $customer_id,
                    'file_name'   => $client_name,
                    'file_path'   => $file_path . '/' . $new_name,
                    'file_url'    => base_url($file_path . '/' . $new_name),
                    'mime'        => $mime_type,
                    'added_by'    => $this->payload['requester'],
                    'added_on'    => date('Y-m-d H:i:s'),
                ];

                if (!$this->customer_attachment->insert($data)) {
                    return false;
                }
            }
        }

        return true;
    }

    /**
     * Get attachments
     */
    public function get_attachments()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $customer_id = $this->payload['customer_id'];
        $where       = ['customer_id' => $customer_id, 'is_deleted' => 0];
        $attachments = $this->customer_attachment->select('', $where) ?: [];

        $response_status = SUCCESS;
        $response        = ['data' => $attachments];

        return $this->_create_response($response_status, $response);
    }

    /**
     * Delete attachment
     */
    public function delete_attachment()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $attachment_id = $this->payload['attachment_id'];
        $where         = ['id' => $attachment_id, 'is_deleted' => 0];

        if (!$attachment = $this->customer_attachment->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response        = ['Attachment not found.'];
        } else {
            $values = [
                'is_deleted' => 1,
                'updated_by' => $this->payload['requester'],
                'updated_on' => date('Y-m-d H:i:s'),
            ];

            if (!$this->customer_attachment->update(['id' => $attachment_id], $values)) {
                $response_status = FAIL;
                $response        = ['Failed to delete attachment.'];
            } else {
                $response_status = SUCCESS;
                $response        = ['message' => 'Attachment deleted successfully.'];
            }
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Get suggestions
     */
    public function get_suggestions()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $keyword   = $this->payload['keyword'] ?? '';
        $customers = $this->customer->get_suggestions($keyword) ?: [];

        $response_status = SUCCESS;
        $response        = ['data' => ['customers' => $customers]];

        return $this->_create_response($response_status, $response);
    }
}