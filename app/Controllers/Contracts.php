<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Contract;
use App\Models\Contract_route;

class Contracts extends MYT_Controller
{
    protected $contract;
    protected $contract_route;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->contract       = new Contract();
        $this->contract_route = new Contract_route();
        $this->db             = \Config\Database::connect();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $contract_id = $this->payload['contract_id'] ?? null;
        $customer_id = $this->payload['customer_id'] ?? null;
        $status      = $this->payload['status']      ?? null;
        $date_from   = $this->payload['date_from']   ?? null;
        $date_to     = $this->payload['date_to']     ?? null;

        $contracts = $this->contract->get_details($contract_id, $customer_id, $status, $date_from, $date_to) ?: [];

        if ($contract_id && !empty($contracts)) {
            $contracts[0]['routes'] = $this->contract_route->select('', ['contract_id' => $contract_id, 'is_deleted' => 0]) ?: [];
        }

        $response_status = empty($contracts) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($contracts) ? ['No contracts found.'] : ['data' => $contract_id ? $contracts[0] : $contracts];

        return $this->_create_response($response_status, $response);
    }

    public function create()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $this->db->transBegin();

        if (!$contract_id = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to add contract.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = ['contract_id' => $contract_id, 'message' => 'Contract added successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_create()
    {
        $values = [
            'customer_id'               => $this->payload['customer_id'],
            'date_signed'               => $this->payload['date_signed']               ?? null,
            'authorized_representative' => $this->payload['authorized_representative'] ?? null,
            'payment_terms'             => $this->payload['payment_terms']             ?? null,
            'monthly_rate'              => $this->payload['monthly_rate'],
            'included_trips'            => $this->payload['included_trips'],
            'excess_trip_charge'        => $this->payload['excess_trip_charge'],
            'fuel_price_per_liter'      => $this->payload['fuel_price_per_liter'],
            'km_per_liter'              => $this->payload['km_per_liter']              ?? null,
            'start_date'                => $this->payload['date_start']                ?? $this->payload['start_date'],
            'end_date'                  => $this->payload['date_end']                  ?? $this->payload['end_date'] ?? null,
            'status'                    => 'active',
            'remarks'                   => $this->payload['remarks']                   ?? null,
            'added_by'                  => $this->payload['requester'],
            'added_on'                  => date('Y-m-d H:i:s')
        ];

        if (!$contract_id = $this->contract->insert($values)) return false;

        $contract_number = 'CON-' . date('Y') . '-' . str_pad($contract_id, 4, '0', STR_PAD_LEFT);
        $this->contract->update(['id' => $contract_id], ['contract_number' => $contract_number]);

        $routes = is_string($this->payload['routes'] ?? '') ? json_decode($this->payload['routes'], true) : ($this->payload['routes'] ?? []);
        foreach ($routes as $route) {
            if (empty($route['origin']) || empty($route['destination'])) continue;
            $route_data = [
                'contract_id' => $contract_id,
                'origin'      => $route['origin'],
                'destination' => $route['destination'],
                'distance_km' => $route['distance_km'] ?? null,
                'remarks'     => $route['remarks']     ?? null,
                'added_by'    => $this->payload['requester'],
                'added_on'    => date('Y-m-d H:i:s')
            ];
            if (!$this->contract_route->insert($route_data)) return false;
        }

        return $contract_id;
    }

    public function update()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $contract_id = $this->payload['contract_id'];
        $where       = ['id' => $contract_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$contract = $this->contract->select('', $where, 1)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Contract not found.']);
        } elseif (!$this->_attempt_update($contract)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to update contract.']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['contract_id' => $contract_id, 'message' => 'Contract updated successfully.']);
    }

    protected function _attempt_update($contract)
    {
        $values = [
            'customer_id'               => $this->payload['customer_id'],
            'date_signed'               => $this->payload['date_signed']               ?? null,
            'authorized_representative' => $this->payload['authorized_representative'] ?? null,
            'payment_terms'             => $this->payload['payment_terms']             ?? null,
            'monthly_rate'              => $this->payload['monthly_rate'],
            'included_trips'            => $this->payload['included_trips'],
            'excess_trip_charge'        => $this->payload['excess_trip_charge'],
            'fuel_price_per_liter'      => $this->payload['fuel_price_per_liter'],
            'km_per_liter'              => $this->payload['km_per_liter']              ?? null,
            'start_date'                => $this->payload['date_start']                ?? $this->payload['start_date'],
            'end_date'                  => $this->payload['date_end']                  ?? $this->payload['end_date'] ?? null,
            'status'                    => $this->payload['status'],
            'remarks'                   => $this->payload['remarks']                   ?? null,
            'updated_by'                => $this->payload['requester'],
            'updated_on'                => date('Y-m-d H:i:s')
        ];

        if (!$this->contract->update(['id' => $contract->id], $values)) return false;

        $this->contract_route->update(
            ['contract_id' => $contract->id, 'is_deleted' => 0],
            ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]
        );

        $routes = is_string($this->payload['routes'] ?? '') ? json_decode($this->payload['routes'], true) : ($this->payload['routes'] ?? []);
        foreach ($routes as $route) {
            $route_data = [
                'contract_id' => $contract->id,
                'origin'      => $route['origin'],
                'destination' => $route['destination'],
                'distance_km' => $route['distance_km'] ?? null,
                'remarks'     => $route['remarks']     ?? null,
                'added_by'    => $this->payload['requester'],
                'added_on'    => date('Y-m-d H:i:s')
            ];
            if (!$this->contract_route->insert($route_data)) return false;
        }
        return true;
    }

    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $contract_id = $this->payload['contract_id'];
        $where       = ['id' => $contract_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$this->contract->select('', $where, 1)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Contract not found.']);
        } elseif (!$this->_attempt_delete($contract_id)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to delete contract.']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Contract deleted successfully.']);
    }

    protected function _attempt_delete($contract_id)
    {
        $values = ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')];
        if (!$this->contract->update(['id' => $contract_id], $values)) return false;
        $this->contract_route->update(['contract_id' => $contract_id, 'is_deleted' => 0], $values);
        return true;
    }

    public function trip_summary()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $contract_id = $this->payload['contract_id'];
        $contract    = $this->contract->select('', ['id' => $contract_id, 'is_deleted' => 0], 1);

        if (!$contract) return $this->_create_response(FAIL_NOT_FOUND, ['Contract not found.']);

        $trips = $this->db->query("
            SELECT t.id, COALESCE(t.actual_departure_datetime, t.expected_departure_datetime, t.expected_arrival_datetime) AS trip_date,
                   cr.origin, cr.destination, t.is_excess, t.excess_charge, t.fuel_additional_charge
            FROM trip t
            LEFT JOIN contract_route cr ON cr.id = t.contract_route_id AND cr.is_deleted = 0
            WHERE t.contract_id = ? AND t.is_deleted = 0
            ORDER BY trip_date DESC
        ", [$contract_id])->getResultArray();

        $total_trips_used = count($trips);
        $included_trips   = (int) ($contract->included_trips ?? 0);

        return $this->_create_response(SUCCESS, ['data' => [
            'included_trips'   => $included_trips,
            'total_trips_used' => $total_trips_used,
            'excess_trips'     => max(0, $total_trips_used - $included_trips),
            'trips'            => $trips,
        ]]);
    }

    public function get_suggestions()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        
        $keyword = $this->payload['keyword'] ?? '';
        $customers = $this->db->query("SELECT DISTINCT c.customer_id AS id, cu.trade_name AS label FROM contract c JOIN customer cu ON cu.id = c.customer_id WHERE c.is_deleted = 0 AND (cu.trade_name LIKE ? OR cu.first_name LIKE ? OR cu.last_name LIKE ?) LIMIT 10", ["%$keyword%", "%$keyword%", "%$keyword%"])->getResultArray();
        $contracts = $this->db->query("SELECT id, contract_number AS label FROM contract WHERE is_deleted = 0 AND contract_number LIKE ? LIMIT 10", ["%$keyword%"])->getResultArray();

        return $this->_create_response(SUCCESS, ['data' => ['customers' => $customers, 'contracts' => $contracts]]);
    }

    public function get_authorized_signatory()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        
        $contact = $this->db->query("SELECT CONCAT(first_name, ' ', last_name) AS full_name FROM customer_contact WHERE customer_id = ? AND role = 'Authorized Signatory' AND is_deleted = 0 ORDER BY added_on DESC LIMIT 1", [$this->payload['customer_id']])->getRowArray();
        
        return $this->_create_response(SUCCESS, ['data' => $contact ? $contact['full_name'] : null]);
    }
}