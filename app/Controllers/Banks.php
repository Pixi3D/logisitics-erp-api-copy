<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Bank;

class Banks extends MYT_Controller
{
    protected $bank;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->bank = new Bank();
        $this->db   = \Config\Database::connect();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $bank_id   = $this->payload['bank_id']   ?? null;
        $bank_name = $this->payload['bank_name'] ?? null;

        $banks = $this->bank->get_details($bank_id, $bank_name) ?: [];

        $response_status = empty($banks) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($banks) ? ['No banks found.'] : ['data' => $bank_id ? $banks[0] : $banks];

        return $this->_create_response($response_status, $response);
    }

    public function create()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $this->db->transBegin();

        if (!$bank_id = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to add bank.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = ['bank_id' => $bank_id, 'message' => 'Bank created successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_create()
    {
        $beginning_bal = (float) ($this->payload['beginning_bal'] ?? 0);

        $values = [
            'bank_name'      => $this->payload['bank_name'],
            'account_name'   => $this->payload['account_name']   ?? null,
            'account_number' => $this->payload['account_number'] ?? null,
            'beginning_bal'  => $beginning_bal,
            'current_bal'    => $beginning_bal,
            'added_by'       => $this->payload['requester'],
            'added_on'       => date('Y-m-d H:i:s'),
        ];

        return $this->bank->insert($values);
    }

    public function update()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $bank_id = $this->payload['bank_id'];
        $where   = ['id' => $bank_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$bank = $this->bank->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response        = ['Bank not found.'];
        } elseif (!$this->_attempt_update($bank)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to update bank.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = ['message' => 'Bank updated successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_update($bank)
    {
        $values = [
            'bank_name'      => $this->payload['bank_name'],
            'account_name'   => $this->payload['account_name']   ?? null,
            'account_number' => $this->payload['account_number'] ?? null,
            'beginning_bal'  => $this->payload['beginning_bal']  ?? $bank->beginning_bal,
            'updated_by'     => $this->payload['requester'],
            'updated_on'     => date('Y-m-d H:i:s'),
        ];

        return $this->bank->update(['id' => $bank->id], $values);
    }

    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $bank_id = $this->payload['bank_id'];
        $where   = ['id' => $bank_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$this->bank->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response        = ['Bank not found.'];
        } elseif (!$this->_attempt_delete($bank_id)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to delete bank.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = ['message' => 'Bank deleted successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_delete($bank_id)
    {
        $values = [
            'is_deleted' => 1,
            'updated_by' => $this->payload['requester'],
            'updated_on' => date('Y-m-d H:i:s')
        ];

        return $this->bank->update(['id' => $bank_id], $values);
    }
}