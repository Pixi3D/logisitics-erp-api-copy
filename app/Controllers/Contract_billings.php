<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Contract_billing;
use App\Models\Contract_billing_payment;
use App\Models\Contract;
use App\Models\Customer;

class Contract_billings extends MYT_Controller
{
    protected $contract_billing;
    protected $contract_billing_payment;
    protected $contract;
    protected $customer;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->contract_billing         = new Contract_billing();
        $this->contract_billing_payment = new Contract_billing_payment();
        $this->contract                 = new Contract();
        $this->customer                 = new Customer();
        $this->db                       = \Config\Database::connect();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $billing_id = $this->payload['billing_id'] ?? null;
        $filters = [
            'customer_id'    => $this->payload['customer_id']    ?? null,
            'contract_id'    => $this->payload['contract_id']    ?? null,
            'billing_number' => $this->payload['billing_number'] ?? null,
            'status'         => $this->payload['status']         ?? null,
            'month_from'     => $this->payload['month_from']     ?? null,
            'month_to'       => $this->payload['month_to']       ?? null,
        ];

        $billings = $this->contract_billing->get_details($billing_id, $filters) ?: [];

        if ($billing_id && !empty($billings)) {
            $billings[0]['trips']    = $this->contract_billing->get_trips_for_billing($billings[0]['contract_id'], $billings[0]['billing_period_start'], $billings[0]['billing_period_end']) ?: [];
            $billings[0]['payments'] = $this->contract_billing_payment->get_details(null, ['billing_id' => $billing_id]) ?: [];
        }

        $response_status = empty($billings) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($billings) ? ['No billings found.'] : ['data' => $billing_id ? $billings[0] : $billings];

        return $this->_create_response($response_status, $response);
    }

    public function create()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $this->db->transBegin();

        if (!$result = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to create billing.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = array_merge(['message' => 'Billing created successfully.'], $result);
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_create()
    {
        $contract_id  = $this->payload['contract_id'];
        $period_start = $this->payload['billing_period_start'];
        $period_end   = $this->payload['billing_period_end'];

        if ($this->contract_billing->is_duplicate($contract_id, $period_start, $period_end)) {
            $this->error_message = 'A billing for this contract and period already exists.';
            return false;
        }

        $contract = $this->contract->get_details($contract_id);
        if (empty($contract)) return false;
        $contract = $contract[0];

        $trips = $this->contract_billing->get_trips_for_billing($contract_id, $period_start, $period_end) ?: [];
        $excess_trip_total = 0; $fuel_surcharge_total = 0;
        foreach ($trips as $trip) {
            $excess_trip_total    += (float) $trip['excess_charge'];
            $fuel_surcharge_total += (float) $trip['fuel_additional_charge'];
        }

        $grand_total = (float) $contract['monthly_rate'] + $excess_trip_total + $fuel_surcharge_total;

        $data = [
            'billing_number'       => 'TEMP',
            'contract_id'          => $contract_id,
            'customer_id'          => $contract['customer_id'],
            'billing_period_start' => $period_start,
            'billing_period_end'   => $period_end,
            'total_trips'          => count($trips),
            'included_trips'       => (int) $contract['included_trips'],
            'excess_trips'         => max(0, count($trips) - (int) $contract['included_trips']),
            'monthly_rate'         => (float) $contract['monthly_rate'],
            'excess_trip_charge'   => (float) $contract['excess_trip_charge'],
            'excess_trip_total'    => $excess_trip_total,
            'fuel_surcharge_total' => $fuel_surcharge_total,
            'grand_total'          => $grand_total,
            'amount_paid'          => 0,
            'balance'              => $grand_total,
            'status'               => 'open_bill',
            'remarks'              => $this->payload['remarks'] ?? null,
            'billing_date'         => $this->payload['billing_date'] ?? date('Y-m-d'),
            'due_date'             => $this->payload['due_date'] ?? null,
            'added_by'             => $this->payload['requester'],
            'added_on'             => date('Y-m-d H:i:s'),
        ];

        if (!$billing_id = $this->contract_billing->insert($data)) return false;

        $billing_number = 'BL-' . date('Ym', strtotime($period_start)) . '-' . str_pad($billing_id, 4, '0', STR_PAD_LEFT);
        $this->contract_billing->update(['id' => $billing_id], ['billing_number' => $billing_number]);

        foreach ($trips as $trip) {
            $this->db->table('contract_billing_trip')->insert([
                'billing_id'             => $billing_id,
                'trip_id'                => $trip['id'],
                'contract_route_id'      => $trip['contract_route_id'] ?? 0,
                'truck_id'               => $trip['truck_id']          ?? 0,
                'trip_date'              => $trip['trip_date']         ?? null,
                'is_excess'              => $trip['is_excess']         ?? 0,
                'excess_charge'          => $trip['excess_charge']     ?? 0,
                'actual_fuel_price'      => $trip['actual_fuel_price'] ?? 0,
                'fuel_additional_charge' => $trip['fuel_additional_charge'] ?? 0,
                'added_on'               => date('Y-m-d H:i:s'),
            ]);
        }

        $this->db->query('UPDATE customer SET credit_balance = credit_balance - ?, updated_by = ?, updated_on = ? WHERE id = ? AND is_deleted = 0', [$grand_total, $this->payload['requester'], date('Y-m-d H:i:s'), $contract['customer_id']]);

        return ['billing_id' => $billing_id, 'billing_number' => $billing_number];
    }

    public function update()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        
        $billing_id = $this->payload['billing_id'];
        $where      = ['id' => $billing_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$this->contract_billing->select('', $where, 1)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Billing not found.']);
        }

        $data = [
            'remarks'    => $this->payload['remarks']  ?? null,
            'status'     => $this->payload['status']   ?? 'open_bill',
            'due_date'   => $this->payload['due_date'] ?? null,
            'updated_by' => $this->payload['requester'],
            'updated_on' => date('Y-m-d H:i:s'),
        ];

        if (!$this->contract_billing->update($where, $data)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to update billing.']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Billing updated successfully.']);
    }

    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        
        $billing_id = $this->payload['billing_id'];
        $where      = ['id' => $billing_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$this->contract_billing->select('', $where, 1)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Billing not found.']);
        }

        $data = ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')];
        if (!$this->contract_billing->update($where, $data)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to delete billing.']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Billing deleted successfully.']);
    }

    public function preview()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $contract = $this->contract->get_details($this->payload['contract_id']);
        if (empty($contract)) return $this->_create_response(FAIL_NOT_FOUND, ['Contract not found.']);
        $contract = $contract[0];
        
        $customer = $this->customer->get_details($contract['customer_id']);
        $customer = empty($customer) ? [] : $customer[0];

        $trips = $this->contract_billing->get_trips_for_billing($this->payload['contract_id'], $this->payload['period_start'], $this->payload['period_end']) ?: [];
        $excess_trip_total = 0; $fuel_surcharge_total = 0;

        $mapped = array_map(function ($trip) use (&$excess_trip_total, &$fuel_surcharge_total) {
            $excess_charge = $trip['is_excess'] ? (float) $trip['excess_charge'] : 0;
            $fuel_charge   = (float) $trip['fuel_additional_charge'];
            $excess_trip_total    += $excess_charge;
            $fuel_surcharge_total += $fuel_charge;
            return array_merge($trip, ['is_excess' => (bool)$trip['is_excess'], 'excess_charge' => $excess_charge, 'fuel_additional_charge' => $fuel_charge]);
        }, $trips);

        return $this->_create_response(SUCCESS, ['data' => [
            'trips' => $mapped,
            'summary' => [
                'monthly_rate'         => (float)$contract['monthly_rate'],
                'total_trips'          => count($trips),
                'included_trips'       => (int)$contract['included_trips'],
                'excess_trips'         => max(0, count($trips) - (int)$contract['included_trips']),
                'excess_trip_charge'   => (float)$contract['excess_trip_charge'],
                'excess_trip_total'    => $excess_trip_total,
                'fuel_surcharge_total' => $fuel_surcharge_total,
                'grand_total'          => (float)$contract['monthly_rate'] + $excess_trip_total + $fuel_surcharge_total,
            ],
            'customer' => ['trade_name' => $customer['trade_name'] ?? null, 'trade_address' => $customer['trade_address'] ?? null, 'tin' => $customer['tin'] ?? null]
        ]]);
    }
}