<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\CashDeposit;
use App\Models\Cash_deposit_attachment;
use App\Models\Bank;

class CashDeposits extends MYT_Controller
{
    protected $cash_deposit;
    protected $cash_deposit_attachment;
    protected $bank;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->cash_deposit            = new CashDeposit();
        $this->cash_deposit_attachment = new Cash_deposit_attachment();
        $this->bank                    = new Bank();
        $this->db                      = \Config\Database::connect();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $deposit_id = $this->payload['deposit_id'] ?? null;
        $filters = [
            'bank_id'     => $this->payload['bank_id']     ?? null,
            'customer_id' => $this->payload['customer_id'] ?? null,
            'date_from'   => $this->payload['date_from']   ?? null,
            'date_to'     => $this->payload['date_to']     ?? null,
        ];

        $deposits = $this->cash_deposit->get_details($deposit_id, $filters) ?: [];

        if ($deposit_id && !empty($deposits)) {
            $deposits[0]['payments'] = $this->cash_deposit->get_deposit_payments($deposit_id) ?: [];
        }

        $response_status = empty($deposits) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($deposits) ? ['No deposits found.'] : ['data' => $deposit_id ? $deposits[0] : $deposits];

        return $this->_create_response($response_status, $response);
    }

    public function get_undeposited()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $payments = $this->cash_deposit->get_undeposited_payments() ?: [];
        
        return $this->_create_response(SUCCESS, ['data' => $payments]);
    }

    public function create()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $this->db->transBegin();

        if (!$deposit_id = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to create cash deposit.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($deposit_id, 'assets/cash_deposits/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = ['deposit_id' => $deposit_id, 'message' => 'Cash deposit recorded successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_create()
    {
        $bank_id      = $this->payload['bank_id'];
        $deposit_date = $this->payload['deposit_date'];
        $payment_ids  = is_string($this->payload['payment_ids'] ?? '') ? json_decode($this->payload['payment_ids'], true) : ($this->payload['payment_ids'] ?? []);

        if (empty($payment_ids)) return false;

        $placeholders = implode(',', array_fill(0, count($payment_ids), '?'));
        $sum_query = $this->db->query("SELECT SUM(amount) as total FROM contract_billing_payment WHERE id IN ($placeholders) AND is_deleted = 0", $payment_ids);
        $total_amount = $sum_query ? (float) ($sum_query->getRowArray()['total'] ?? 0) : 0;

        $deposit_data = [
            'bank_id'      => $bank_id,
            'deposit_date' => $deposit_date,
            'total_amount' => $total_amount,
            'remarks'      => $this->payload['remarks'] ?? null,
            'added_by'     => $this->payload['requester'],
            'added_on'     => date('Y-m-d H:i:s'),
        ];

        if (!$deposit_id = $this->cash_deposit->insert($deposit_data)) return false;

        foreach ($payment_ids as $pid) {
            $this->db->query("INSERT INTO cash_deposit_payment (cash_deposit_id, payment_id) VALUES (?, ?)", [$deposit_id, $pid]);
        }

        $this->db->query("UPDATE contract_billing_payment SET cash_deposit_id = ?, updated_by = ?, updated_on = ? WHERE id IN ($placeholders) AND is_deleted = 0", array_merge([$deposit_id, $this->payload['requester'], date('Y-m-d H:i:s')], $payment_ids));
        
        $this->db->query("UPDATE bank SET current_bal = current_bal + ?, updated_by = ?, updated_on = ? WHERE id = ?", [$total_amount, $this->payload['requester'], date('Y-m-d H:i:s'), $bank_id]);

        return $deposit_id;
    }

    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $deposit_id = $this->payload['deposit_id'];
        $where      = ['id' => $deposit_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$deposit = $this->cash_deposit->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response        = ['Deposit not found.'];
        } elseif (!$this->_attempt_delete($deposit)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to delete deposit.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = ['message' => 'Deposit deleted successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_delete($deposit)
    {
        $this->db->query("UPDATE bank SET current_bal = current_bal - ?, updated_by = ?, updated_on = ? WHERE id = ?", [$deposit->total_amount, $this->payload['requester'], date('Y-m-d H:i:s'), $deposit->bank_id]);
        $this->db->query("UPDATE contract_billing_payment SET cash_deposit_id = NULL, updated_by = ?, updated_on = ? WHERE cash_deposit_id = ?", [$this->payload['requester'], date('Y-m-d H:i:s'), $deposit->id]);

        return $this->cash_deposit->update(['id' => $deposit->id], ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
    }

    public function _upload_attachments($deposit_id, $path)
    {
        $files     = $this->request->getFileMultiple('attachments');
        $file_path = $path . $deposit_id;

        if (empty($files)) return false;

        $dir = $file_path . '/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
            write_file($dir . 'index.html', 'Directory access is forbidden.');
        }

        foreach ($files as $file) {
            if (!$file->isValid() || $file->hasMoved()) continue;

            $client_name = $file->getClientName();
            $mime_type   = $file->getMimeType();

            if (empty($this->cash_deposit_attachment->select('', ['deposit_id' => $deposit_id, 'file_name' => $client_name, 'is_deleted' => 0]))) {
                $new_name = $file->getRandomName();
                $file->move($dir, $new_name);

                $data = [
                    'deposit_id' => $deposit_id,
                    'file_name'  => $client_name,
                    'file_path'  => $file_path . '/' . $new_name,
                    'file_url'   => base_url($file_path . '/' . $new_name),
                    'mime'       => $mime_type,
                    'added_by'   => $this->payload['requester'],
                    'added_on'   => date('Y-m-d H:i:s'),
                ];
                if (!$this->cash_deposit_attachment->insert($data)) return false;
            }
        }
        return true;
    }

    public function get_attachments()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $deposit_id  = $this->payload['deposit_id'];
        $attachments = $this->cash_deposit_attachment->select('', ['deposit_id' => $deposit_id, 'is_deleted' => 0]) ?: [];

        return $this->_create_response(SUCCESS, ['data' => $attachments]);
    }

    public function delete_attachment()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $this->cash_deposit_attachment->update(
            ['id' => $this->payload['attachment_id']], 
            ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]
        );

        return $this->_create_response(SUCCESS, ['message' => 'Attachment deleted successfully.']);
    }
}