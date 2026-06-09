<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Contract_route;
use App\Models\Contract;

class Contract_routes extends MYT_Controller
{
    protected $contract_route;
    protected $contract;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->contract_route = new Contract_route();
        $this->contract       = new Contract();
        $this->db             = \Config\Database::connect();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $route_id    = $this->payload['route_id']    ?? null;
        $contract_id = $this->payload['contract_id'] ?? null;

        $routes = $this->contract_route->get_details($route_id, $contract_id) ?: [];

        $response_status = empty($routes) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($routes) ? ['No routes found.'] : ['data' => $route_id ? $routes[0] : $routes];

        return $this->_create_response($response_status, $response);
    }

    public function create()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        
        $this->db->transBegin();
        if (!$this->contract->select('', ['id' => $this->payload['contract_id'], 'is_deleted' => 0], 1)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Contract not found.']);
        } elseif (!$route_id = $this->_attempt_create()) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to add route.']);
        }
        
        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['route_id' => $route_id, 'message' => 'Route added successfully.']);
    }

    private function _attempt_create()
    {
        $values = [
            'contract_id' => $this->payload['contract_id'],
            'origin'      => $this->payload['origin'],
            'destination' => $this->payload['destination'],
            'distance_km' => $this->payload['distance_km'] ?? null,
            'remarks'     => $this->payload['remarks']     ?? null,
            'added_by'    => $this->payload['requester'],
            'added_on'    => date('Y-m-d H:i:s'),
        ];
        return $this->contract_route->insert($values);
    }

    public function update()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        
        $this->db->transBegin();
        if (!$route = $this->contract_route->select('', ['id' => $this->payload['route_id'], 'is_deleted' => 0], 1)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Route not found.']);
        } elseif (!$this->_attempt_update($route)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to update route.']);
        }
        
        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Route updated successfully.']);
    }

    private function _attempt_update($route)
    {
        $values = [
            'origin'      => $this->payload['origin'],
            'destination' => $this->payload['destination'],
            'distance_km' => $this->payload['distance_km'] ?? null,
            'remarks'     => $this->payload['remarks']     ?? null,
            'updated_by'  => $this->payload['requester'],
            'updated_on'  => date('Y-m-d H:i:s'),
        ];
        return $this->contract_route->update(['id' => $route->id], $values);
    }

    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        
        $this->db->transBegin();
        if (!$route = $this->contract_route->select('', ['id' => $this->payload['route_id'], 'is_deleted' => 0], 1)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Route not found.']);
        } elseif (!$this->_attempt_delete($route->id)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to delete route.']);
        }
        
        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Route deleted successfully.']);
    }

    private function _attempt_delete($route_id)
    {
        return $this->contract_route->update(
            ['id' => $route_id], 
            ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]
        );
    }
}