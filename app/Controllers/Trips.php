<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Trip;
use App\Models\Trip_driver;
use App\Models\Trip_helper;
use App\Models\Trip_attachment;
use App\Models\Contract;
use App\Models\Contract_route;
use App\Models\Truck;
use App\Models\Driver;
use App\Models\Helper;

class Trips extends MYT_Controller
{
    protected $trip;
    protected $trip_driver;
    protected $trip_helper;
    protected $trip_attachment;
    protected $contract;
    protected $contract_route;
    protected $truck;
    protected $driver;
    protected $helper;

    // Temporary properties to pass calculated data back to the response
    private $is_excess = 0;
    private $excess_charge = 0.00;
    private $fuel_additional_charge = 0.00;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->trip            = new Trip();
        $this->trip_driver     = new Trip_driver();
        $this->trip_helper     = new Trip_helper();
        $this->trip_attachment = new Trip_attachment();
        $this->contract        = new Contract();
        $this->contract_route  = new Contract_route();
        $this->truck           = new Truck();
        $this->driver          = new Driver();
        $this->helper          = new Helper();
        $this->db              = \Config\Database::connect();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $trip_id = $this->payload['trip_id'] ?? null;
        $filters = [
            'customer_id' => $this->payload['customer_id'] ?? null,
            'contract_id' => $this->payload['contract_id'] ?? null,
            'truck_id'    => $this->payload['truck_id']    ?? null,
            'driver_id'   => $this->payload['driver_id']   ?? null,
            'helper_id'   => $this->payload['helper_id']   ?? null,
            'route_id'    => $this->payload['route_id']    ?? null,
            'date_from'   => $this->payload['date_from']   ?? null,
            'date_to'     => $this->payload['date_to']     ?? null,
        ];

        $trips = $this->trip->get_details($trip_id, $filters) ?: [];

        if ($trip_id && !empty($trips)) {
            $trips[0]['driver'] = $this->trip_driver->get_by_trip_id($trip_id)[0] ?? null;
            $trips[0]['helper'] = $this->trip_helper->get_by_trip_id($trip_id)[0] ?? null;
        }

        $response_status = empty($trips) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($trips) ? ['No trips found.'] : ['data' => $trip_id ? $trips[0] : $trips];

        return $this->_create_response($response_status, $response);
    }

    public function get_contract_trip_info()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $contract_id = $this->payload['contract_id'];
        $trip_date   = $this->payload['trip_date'] ?? date('Y-m-d');

        if (!$contract = $this->contract->select('', ['id' => $contract_id, 'is_deleted' => 0], 1)) {
            return $this->_create_response(FAIL_NOT_FOUND, ['Contract not found.']);
        }

        $month_start      = date('Y-m-01', strtotime($trip_date));
        $month_end        = date('Y-m-t',  strtotime($trip_date));
        $trips_this_month = $this->trip->count_trips_by_contract_and_month($contract_id, $month_start, $month_end);
        $included_trips   = (int) $contract->included_trips;

        return $this->_create_response(SUCCESS, ['data' => [
            'contract_id'          => $contract_id,
            'included_trips'       => $included_trips,
            'trips_this_month'     => $trips_this_month,
            'remaining_trips'      => max(0, $included_trips - $trips_this_month),
            'next_is_excess'       => $trips_this_month >= $included_trips,
            'excess_trip_charge'   => $contract->excess_trip_charge,
            'fuel_price_per_liter' => $contract->fuel_price_per_liter,
            'km_per_liter'         => $contract->km_per_liter,
        ]]);
    }

    public function create()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $this->db->transBegin();

        if (!$trip_id = $this->_attempt_create()) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, [$this->error_message ?? 'Failed to record trip.']);
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($trip_id, 'assets/trips/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, [
            'message'                => 'Trip recorded successfully.',
            'trip_id'                => $trip_id,
            'is_excess'              => (bool) $this->is_excess,
            'excess_charge'          => $this->excess_charge,
            'fuel_additional_charge' => $this->fuel_additional_charge,
        ]);
    }

    private function _attempt_create()
    {
        $contract_id       = $this->payload['contract_id'];
        $contract_route_id = $this->payload['contract_route_id'];
        $truck_id          = $this->payload['truck_id'];
        $driver_id         = $this->payload['driver_id'];
        $helper_id         = $this->payload['helper_id'] ?? null;
        
        $expected_departure_datetime = $this->payload['expected_departure_datetime'];
        $estimated_hours             = (float) ($this->payload['estimated_hours'] ?? 8);
        $expected_arrival_datetime   = date('Y-m-d H:i:s', strtotime($expected_departure_datetime . ' +' . $estimated_hours . ' hours'));
        $actual_fuel_price           = (float) ($this->payload['actual_fuel_price'] ?? 0);

        if (!$driver_id) { $this->error_message = 'Driver is required.'; return false; }
        if (!$contract = $this->contract->select('', ['id' => $contract_id, 'is_deleted' => 0], 1)) { $this->error_message = 'Contract not found.'; return false; }
        if (!$route = $this->contract_route->select('', ['id' => $contract_route_id, 'contract_id' => $contract_id, 'is_deleted' => 0], 1)) { $this->error_message = 'Route invalid.'; return false; }
        if (!$truck = $this->truck->select('', ['id' => $truck_id, 'is_deleted' => 0], 1)) { $this->error_message = 'Truck not found.'; return false; }

        if ($this->trip->check_asset_conflict('truck', $truck_id, $expected_departure_datetime, $expected_arrival_datetime) > 0) { $this->error_message = 'Truck is already assigned during this window.'; return false; }
        if ($this->trip->check_asset_conflict('driver', $driver_id, $expected_departure_datetime, $expected_arrival_datetime) > 0) { $this->error_message = 'Driver is already assigned during this window.'; return false; }
        if ($helper_id && $this->trip->check_asset_conflict('helper', $helper_id, $expected_departure_datetime, $expected_arrival_datetime) > 0) { $this->error_message = 'Helper is already assigned during this window.'; return false; }

        $trips_this_month = $this->trip->count_trips_by_contract_and_month($contract_id, date('Y-m-01', strtotime($expected_departure_datetime)), date('Y-m-t', strtotime($expected_departure_datetime)));
        $this->is_excess  = ($trips_this_month >= (int) $contract->included_trips) ? 1 : 0;
        $this->excess_charge = $this->is_excess ? (float) $contract->excess_trip_charge : 0.00;

        $agreed_fuel_price = (float) $contract->fuel_price_per_liter;
        $distance_km       = (float) $route->distance_km;
        $km_per_liter      = (float) $contract->km_per_liter;

        if ($km_per_liter > 0 && $distance_km > 0 && $actual_fuel_price > $agreed_fuel_price) {
            $this->fuel_additional_charge = round(($actual_fuel_price - $agreed_fuel_price) * ($distance_km / $km_per_liter), 2);
        }

        $trip_data = [
            'contract_id'                 => $contract_id,
            'contract_route_id'           => $contract_route_id,
            'truck_id'                    => $truck_id,
            'expected_departure_datetime' => $expected_departure_datetime,
            'expected_arrival_datetime'   => $expected_arrival_datetime,
            'status'                      => 'scheduled',
            'is_excess'                   => $this->is_excess,
            'excess_charge'               => $this->excess_charge,
            'actual_fuel_price'           => $actual_fuel_price,
            'fuel_additional_charge'      => $this->fuel_additional_charge,
            'remarks'                     => $this->payload['remarks'] ?? null,
            'added_by'                    => $this->payload['requester'],
            'added_on'                    => date('Y-m-d H:i:s')
        ];

        if (!$trip_id = $this->trip->insert($trip_data)) return false;

        if (!$this->trip_driver->insert(['trip_id' => $trip_id, 'driver_id' => $driver_id, 'added_by' => $this->payload['requester'], 'added_on' => date('Y-m-d H:i:s')])) return false;
        if ($helper_id && !$this->trip_helper->insert(['trip_id' => $trip_id, 'helper_id' => $helper_id, 'added_by' => $this->payload['requester'], 'added_on' => date('Y-m-d H:i:s')])) return false;

        $this->truck->update(['id' => $truck_id], ['status' => 'dispatched', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
        $this->driver->update(['id' => $driver_id], ['status' => 'dispatched', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
        if ($helper_id) $this->helper->update(['id' => $helper_id], ['status' => 'dispatched', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);

        return $trip_id;
    }

    public function update()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $this->db->transBegin();

        if (!$this->_attempt_update()) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, [$this->error_message ?? 'Failed to update trip.']);
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($this->payload['trip_id'], 'assets/trips/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, [
            'message'                => 'Trip updated successfully.',
            'fuel_additional_charge' => $this->fuel_additional_charge,
        ]);
    }

    private function _attempt_update()
    {
        $trip_id           = $this->payload['trip_id'];
        $driver_id         = $this->payload['driver_id'];
        $helper_id         = $this->payload['helper_id'] ?? null;
        $actual_fuel_price = (float) ($this->payload['actual_fuel_price'] ?? 0);
        $contract_route_id = $this->payload['contract_route_id'];
        $truck_id          = $this->payload['truck_id'];
        $expected_departure_datetime = $this->payload['expected_departure_datetime'];
        $estimated_hours             = (float) ($this->payload['estimated_hours'] ?? 8);
        $expected_arrival_datetime   = date('Y-m-d H:i:s', strtotime($expected_departure_datetime . ' +' . $estimated_hours . ' hours'));

        if (!$driver_id) { $this->error_message = 'Driver is required.'; return false; }
        
        $trip = $this->trip->get_details($trip_id);
        if (empty($trip)) { $this->error_message = 'Trip not found.'; return false; }
        $trip = $trip[0];

        if (!$route = $this->contract_route->select('', ['id' => $contract_route_id, 'is_deleted' => 0], 1)) { $this->error_message = 'Route not found.'; return false; }
        if (!$truck = $this->truck->select('', ['id' => $truck_id, 'is_deleted' => 0], 1)) { $this->error_message = 'Truck not found.'; return false; }

        if ($this->trip->check_asset_conflict('truck', $truck_id, $expected_departure_datetime, $expected_arrival_datetime, $trip_id) > 0) { $this->error_message = 'Truck conflict.'; return false; }
        if ($this->trip->check_asset_conflict('driver', $driver_id, $expected_departure_datetime, $expected_arrival_datetime, $trip_id) > 0) { $this->error_message = 'Driver conflict.'; return false; }
        if ($helper_id && $this->trip->check_asset_conflict('helper', $helper_id, $expected_departure_datetime, $expected_arrival_datetime, $trip_id) > 0) { $this->error_message = 'Helper conflict.'; return false; }

        if ((float)$trip['contract_km_per_liter'] > 0 && (float)$route->distance_km > 0 && $actual_fuel_price > (float)$trip['agreed_fuel_price']) {
            $this->fuel_additional_charge = round(($actual_fuel_price - (float)$trip['agreed_fuel_price']) * ((float)$route->distance_km / (float)$trip['contract_km_per_liter']), 2);
        }

        $data = [
            'contract_route_id'           => $contract_route_id,
            'truck_id'                    => $truck_id,
            'expected_departure_datetime' => $expected_departure_datetime,
            'expected_arrival_datetime'   => $expected_arrival_datetime,
            'actual_fuel_price'           => $actual_fuel_price,
            'fuel_additional_charge'      => $this->fuel_additional_charge,
            'remarks'                     => $this->payload['remarks'] ?? null,
            'updated_by'                  => $this->payload['requester'],
            'updated_on'                  => date('Y-m-d H:i:s')
        ];

        if (!$this->trip->update(['id' => $trip_id], $data)) return false;

        $this->trip_driver->update(['trip_id' => $trip_id, 'is_deleted' => 0], ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
        if (!$this->trip_driver->insert(['trip_id' => $trip_id, 'driver_id' => $driver_id, 'added_by' => $this->payload['requester'], 'added_on' => date('Y-m-d H:i:s')])) return false;

        $this->trip_helper->update(['trip_id' => $trip_id, 'is_deleted' => 0], ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
        if ($helper_id && !$this->trip_helper->insert(['trip_id' => $trip_id, 'helper_id' => $helper_id, 'added_by' => $this->payload['requester'], 'added_on' => date('Y-m-d H:i:s')])) return false;

        return true;
    }

    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $trip_id = $this->payload['trip_id'];
        $this->db->transBegin();

        if (!$this->trip->select('', ['id' => $trip_id, 'is_deleted' => 0], 1)) {
            $this->db->transRollback();
            return $this->_create_response(FAIL_NOT_FOUND, ['Trip not found.']);
        }

        if (!$this->trip->update(['id' => $trip_id], ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')])) {
            $this->db->transRollback();
            return $this->_create_response(FAIL, ['Failed to delete trip.']);
        }

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Trip deleted successfully.']);
    }

    public function start()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $trip_id = $this->payload['trip_id'];
        $trip    = $this->trip->get_details($trip_id);

        if (empty($trip)) return $this->_create_response(FAIL_NOT_FOUND, ['Trip not found.']);
        if ($trip[0]['status'] !== 'scheduled') return $this->_create_response(FAIL, ['Only scheduled trips can be started.']);

        $this->db->transBegin();

        $this->trip->update(['id' => $trip_id], [
            'status' => 'in_transit', 
            'actual_departure_datetime' => date('Y-m-d H:i:s'), 
            'updated_by' => $this->payload['requester'], 
            'updated_on' => date('Y-m-d H:i:s')
        ]);

        if (!empty($trip[0]['truck_id'])) $this->truck->update(['id' => $trip[0]['truck_id']], ['status' => 'dispatched', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
        
        $driver = $this->trip_driver->get_by_trip_id($trip_id);
        if (!empty($driver[0]['driver_id'])) $this->driver->update(['id' => $driver[0]['driver_id']], ['status' => 'dispatched', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);

        $helper = $this->trip_helper->get_by_trip_id($trip_id);
        if (!empty($helper[0]['helper_id'])) $this->helper->update(['id' => $helper[0]['helper_id']], ['status' => 'dispatched', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Trip started.']);
    }

    public function complete()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $trip_id = $this->payload['trip_id'];
        $trip    = $this->trip->get_details($trip_id);

        if (empty($trip)) return $this->_create_response(FAIL_NOT_FOUND, ['Trip not found.']);

        $this->db->transBegin();

        $this->trip->update(['id' => $trip_id], [
            'status' => 'completed', 
            'actual_arrival_datetime' => date('Y-m-d H:i:s'), 
            'updated_by' => $this->payload['requester'], 
            'updated_on' => date('Y-m-d H:i:s')
        ]);

        if (!empty($trip[0]['truck_id'])) $this->truck->update(['id' => $trip[0]['truck_id']], ['status' => 'active', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
        
        $driver = $this->trip_driver->get_by_trip_id($trip_id);
        if (!empty($driver[0]['driver_id'])) $this->driver->update(['id' => $driver[0]['driver_id']], ['status' => 'active', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);

        $helper = $this->trip_helper->get_by_trip_id($trip_id);
        if (!empty($helper[0]['helper_id'])) $this->helper->update(['id' => $helper[0]['helper_id']], ['status' => 'active', 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);

        $this->db->transCommit();
        return $this->_create_response(SUCCESS, ['message' => 'Trip marked as completed.']);
    }

    public function get_available_assets()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $departure       = $this->payload['expected_departure_datetime'] ?? null;
        $estimated_hours = (float) ($this->payload['estimated_hours'] ?? 8);
        $exclude_trip_id = $this->payload['exclude_trip_id'] ?? null;

        if (!$departure) return $this->_create_response(FAIL, ['expected_departure_datetime is required.']);

        $arrival = date('Y-m-d H:i:s', strtotime($departure . ' +' . $estimated_hours . ' hours'));

        $truck_list  = array_map(fn($t) => array_merge($t, ['is_available' => $this->trip->check_asset_conflict('truck', $t['id'], $departure, $arrival, $exclude_trip_id) === 0]), $this->truck->select('', ['is_deleted' => 0]) ?: []);
        $driver_list = array_map(fn($d) => array_merge($d, ['is_available' => $this->trip->check_asset_conflict('driver', $d['id'], $departure, $arrival, $exclude_trip_id) === 0]), $this->driver->select('', ['is_deleted' => 0]) ?: []);
        $helper_list = array_map(fn($h) => array_merge($h, ['is_available' => $this->trip->check_asset_conflict('helper', $h['id'], $departure, $arrival, $exclude_trip_id) === 0]), $this->helper->select('', ['is_deleted' => 0]) ?: []);

        return $this->_create_response(SUCCESS, ['data' => ['trucks' => $truck_list, 'drivers' => $driver_list, 'helpers' => $helper_list]]);
    }

    public function compute_billing()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $contract_id = $this->payload['contract_id'];
        $month       = $this->payload['month'];
        $month_start = $month . '-01';
        $month_end   = date('Y-m-t', strtotime($month_start));

        if (!$contract = $this->contract->select('', ['id' => $contract_id, 'is_deleted' => 0], 1)) {
            return $this->_create_response(FAIL_NOT_FOUND, ['Contract not found.']);
        }

        $total_trips    = $this->trip->count_trips_by_contract_and_month($contract_id, $month_start, $month_end);
        $included_trips = (int) $contract->included_trips;
        $excess_trips   = max(0, $total_trips - $included_trips);
        $excess_charge  = $excess_trips * (float) $contract->excess_trip_charge;

        return $this->_create_response(SUCCESS, ['data' => [
            'contract_id'    => $contract_id,
            'month'          => $month,
            'monthly_rate'   => $contract->monthly_rate,
            'included_trips' => $included_trips,
            'total_trips'    => $total_trips,
            'excess_trips'   => $excess_trips,
            'excess_charge'  => $excess_charge,
            'total_amount'   => (float) $contract->monthly_rate + $excess_charge
        ]]);
    }

    public function get_suggestions()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $keyword = $this->payload['keyword'] ?? '';
        if (strlen(trim($keyword)) < 1) return $this->_create_response(SUCCESS, ['data' => []]);

        return $this->_create_response(SUCCESS, ['data' => $this->trip->search_suggestions($keyword)]);
    }

    public function _upload_attachments($trip_id, $path)
    {
        $files     = $this->request->getFileMultiple('attachments');
        $file_path = $path . $trip_id;

        if (empty($files)) return false;

        $dir = $file_path . '/';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
            write_file($dir . 'index.html', 'Directory access is forbidden.');
        }

        foreach ($files as $file) {
            if (!$file->isValid() || $file->hasMoved()) continue;

            $client_name = $file->getClientName();
            $ext         = $file->getExtension();
            $mime_type   = $file->getMimeType();
            $display_name = 'TRIP_' . $trip_id . '_Receipt.' . $ext;

            if (empty($this->trip_attachment->select('', ['trip_id' => $trip_id, 'file_name' => $display_name, 'is_deleted' => 0]))) {
                $new_name = $file->getRandomName();
                $file->move($dir, $new_name);

                $data = [
                    'trip_id'   => $trip_id,
                    'file_name' => $display_name,
                    'file_path' => $file_path . '/' . $new_name,
                    'file_url'  => base_url($file_path . '/' . $new_name),
                    'mime'      => $mime_type,
                    'added_by'  => $this->payload['requester'],
                    'added_on'  => date('Y-m-d H:i:s'),
                ];
                if (!$this->trip_attachment->insert($data)) return false;
            }
        }
        return true;
    }

    public function get_attachments()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        $attachments = $this->trip_attachment->select('', ['trip_id' => $this->payload['trip_id'], 'is_deleted' => 0]) ?: [];
        return $this->_create_response(SUCCESS, ['data' => $attachments]);
    }

    public function delete_attachment()
    {
        if (($response = $this->_api_validation()) !== true) return $response;
        $this->trip_attachment->update(['id' => $this->payload['attachment_id']], ['is_deleted' => 1, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]);
        return $this->_create_response(SUCCESS, ['message' => 'Attachment deleted successfully.']);
    }
}