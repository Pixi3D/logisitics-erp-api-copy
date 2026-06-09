<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Contract_billing_payment;
use App\Models\Contract_billing_payment_attachment;
use App\Models\Contract_billing;

class Contract_billing_payments extends MYT_Controller
{
    protected $contract_billing_payment;
    protected $contract_billing_payment_attachment;
    protected $contract_billing;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->contract_billing_payment            = new Contract_billing_payment();
        $this->contract_billing_payment_attachment = new Contract_billing_payment_attachment();
        $this->contract_billing                    = new Contract_billing();
        $this->db                                  = \Config\Database::connect();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $payment_id = $this->payload['payment_id'] ?? null;
        $filters = [
            'billing_id'     => $this->payload['billing_id']     ?? null,
            'payment_method' => $this->payload['payment_method'] ?? null,
            'date_from'      => $this->payload['date_from']      ?? null,
            'date_to'        => $this->payload['date_to']        ?? null,
            'customer_id'    => $this->payload['customer_id']    ?? null,
        ];

        $payments = $this->contract_billing_payment->get_details($payment_id, $filters) ?: [];
        $response_status = empty($payments) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($payments) ? ['No payments found.'] : ['data' => $payment_id ? $payments[0] : $payments];

        return $this->_create_response($response_status, $response);
    }

    public function create()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $this->db->transBegin();

        if (!$payment_id = $this->_attempt_create()) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to record payment.']);
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($payment_id, 'assets/payments/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['payment_id' => $payment_id, 'message' => 'Payment recorded successfully.']);
    }

    private function _attempt_create()
    {
        $billing_id = $this->payload['billing_id'];
        $amount     = $this->payload['amount'];
        
        $billing = $this->contract_billing->get_details($billing_id);
        if (empty($billing)) return false;
        $billing = $billing[0];

        $values = [
            'billing_id'           => $billing_id,
            'payment_date'         => $this->payload['payment_date'],
            'payment_method'       => $this->payload['payment_method'],
            'amount'               => $amount,
            'reference_number'     => $this->payload['reference_number']     ?? null,
            'check_number'         => $this->payload['check_number']         ?? null,
            'check_date'           => $this->payload['check_date']           ?? null,
            'bank_name'            => $this->payload['bank_name']            ?? null,
            'deposit_date'         => $this->payload['deposit_date']         ?? null,
            'deposited_to'         => $this->payload['deposited_to']         ?? null,
            'deposited_to_bank_id' => $this->payload['deposited_to_bank_id'] ?? null,
            'transfer_date'        => $this->payload['transfer_date']        ?? null,
            'remarks'              => $this->payload['remarks']              ?? null,
            'added_by'             => $this->payload['requester'],
            'added_on'             => date('Y-m-d H:i:s'),
        ];

        if (!$payment_id = $this->contract_billing_payment->insert($values)) return false;
        if (!$this->_recompute_billing($billing_id)) return false;

        if (in_array($this->payload['payment_method'], ['check', 'bank_transfer']) && !empty($this->payload['deposited_to_bank_id'])) {
            $this->db->query('UPDATE bank SET current_bal = current_bal + ?, updated_by = ?, updated_on = ? WHERE id = ? AND is_deleted = 0', [$amount, $this->payload['requester'], date('Y-m-d H:i:s'), $this->payload['deposited_to_bank_id']]);
        }

        $this->db->query('UPDATE customer SET credit_balance = credit_balance + ?, updated_by = ?, updated_on = ? WHERE id = ? AND is_deleted = 0', [$amount, $this->payload['requester'], date('Y-m-d H:i:s'), $billing['customer_id']]);

        return $payment_id;
    }

    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $payment_id = $this->payload['payment_id'];
        $where      = ['id' => $payment_id, 'is_deleted' => 0];

        $this->db->transBegin();

        $payment = $this->contract_billing_payment->select('', $where, 1);
        if (!$payment) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Payment not found.']);
        }

        if (!$this->contract_billing_payment->update($where, ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')])) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to delete payment.']);
        }

        if (!$this->_recompute_billing($payment->billing_id)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to recompute billing balance.']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Payment deleted successfully.']);
    }

    private function _recompute_billing($billing_id)
    {
        $billing = $this->contract_billing->get_details($billing_id);
        if (empty($billing)) return false;

        $grand_total = (float) $billing[0]['grand_total'];
        $amount_paid = $this->contract_billing_payment->get_total_paid($billing_id);
        $balance     = $grand_total - $amount_paid;

        $status = $balance <= 0 ? 'closed_bill' : ($amount_paid > 0 ? 'partial' : 'open_bill');

        return $this->contract_billing->update(['id' => $billing_id], ['amount_paid' => $amount_paid, 'balance' => max(0, $balance), 'status' => $status, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
    }

    public function _upload_attachments($payment_id, $path)
    {
        $files     = $this->request->getFileMultiple('attachments');
        $file_path = $path . $payment_id;

        if (empty($files)) return false;

        $dir = $file_path . '/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
            write_file($dir . 'index.html', 'Directory access is forbidden.');
        }

        foreach ($files as $file) {
            if (!$file->isValid() || $file->hasMoved()) continue;

            $file_name = $file->getClientName();
            $mime_type = $file->getMimeType();

            if (empty($this->contract_billing_payment_attachment->select('', ['payment_id' => $payment_id, 'file_name' => $file_name, 'is_deleted' => 0]))) {
                $new_name = $file->getRandomName();
                $file->move($dir, $new_name);

                $this->contract_billing_payment_attachment->insert([
                    'payment_id' => $payment_id, 'file_name' => $file_name, 'file_path' => $file_path . '/' . $new_name,
                    'file_url'   => base_url($file_path . '/' . $new_name), 'mime' => $mime_type,
                    'added_by'   => $this->payload['requester'], 'added_on' => date('Y-m-d H:i:s'),
                ]);
            }
        }
        return true;
    }

    public function get_attachments()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        $attachments = $this->contract_billing_payment_attachment->select('', ['payment_id' => $this->payload['payment_id'], 'is_deleted' => 0]) ?: [];
        return $this->_create_response(SUCCESS, ['data' => $attachments]);
    }

    public function delete_attachment()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        $this->contract_billing_payment_attachment->update(['id' => $this->payload['attachment_id']], ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
        return $this->_create_response(SUCCESS, ['message' => 'Attachment deleted successfully.']);
    }
}