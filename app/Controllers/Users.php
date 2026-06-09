<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\User;
use App\Models\Driver;

class Users extends MYT_Controller
{
    protected $user;
    protected $driver;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->user   = new User();
        $this->driver = new Driver(); 
        $this->db     = \Config\Database::connect();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $user_id = $this->payload['user_id'] ?? null;
        $role    = $this->payload['role']    ?? null;

        $users = $this->user->get_details($user_id, $role) ?: [];

        $response_status = empty($users) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($users) ? ['No users found.'] : ['data' => $user_id ? $users[0] : $users];

        return $this->_create_response($response_status, $response);
    }

    public function create()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $this->db->transBegin();

        if (!$user_id = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to add user.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = [
                'user_id' => $user_id, 
                'message' => 'User added successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_create()
    {
        $role      = $this->payload['role'] ?? 'viewer';
        $driver_id = $role === 'driver' ? ($this->payload['driver_id'] ?? null) : null;

        $values = [
            'first_name' => $this->payload['first_name'],
            'last_name'  => $this->payload['last_name'],
            'email'      => $this->payload['email'],
            'password'   => password_hash($this->payload['password'], PASSWORD_BCRYPT),
            'role'       => $role,
            'driver_id'  => $driver_id,
            'added_by'   => $this->payload['requester'],
            'added_on'   => date('Y-m-d H:i:s'),
        ];

        if (!$user_id = $this->user->insert($values)) {
            return false;
        }

        if ($driver_id) {
            $this->driver->update(
                ['id' => $driver_id], 
                ['user_id' => $user_id, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]
            );
        }

        return $user_id;
    }

    public function update()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $user_id = $this->payload['user_id'];
        $where   = ['id' => $user_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$user = $this->user->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response        = ['User not found.'];
        } elseif (!$this->_attempt_update($user)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to update user.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = ['message' => 'User updated successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_update($user)
    {
        $role      = $this->payload['role'] ?? 'viewer';
        $driver_id = $role === 'driver' ? ($this->payload['driver_id'] ?? null) : null;

        $values = [
            'first_name' => $this->payload['first_name'],
            'last_name'  => $this->payload['last_name'],
            'email'      => $this->payload['email'],
            'role'       => $role,
            'driver_id'  => $driver_id,
            'updated_by' => $this->payload['requester'],
            'updated_on' => date('Y-m-d H:i:s'),
        ];

        if (!empty($this->payload['password'])) {
            $values['password'] = password_hash($this->payload['password'], PASSWORD_BCRYPT);
        }

        if (!$this->user->update(['id' => $user->id], $values)) {
            return false;
        }

        $old_driver_id = $user->driver_id ?? null;

        // Unlink previous driver if it changed
        if ($old_driver_id && $old_driver_id !== $driver_id) {
            $this->driver->update(
                ['id' => $old_driver_id], 
                ['user_id' => null, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]
            );
        }

        // Link new driver
        if ($driver_id) {
            $this->driver->update(
                ['id' => $driver_id], 
                ['user_id' => $user->id, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]
            );
        }

        return true;
    }

    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $user_id = $this->payload['user_id'];
        $where   = ['id' => $user_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$user = $this->user->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response        = ['User not found.'];
        } elseif (!$this->_attempt_delete($user)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response        = ['Failed to delete user.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response        = ['message' => 'User deleted successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    private function _attempt_delete($user)
    {
        $values = [
            'is_deleted' => 1, 
            'updated_by' => $this->payload['requester'], 
            'updated_on' => date('Y-m-d H:i:s')
        ];

        if (!$this->user->update(['id' => $user->id], $values)) {
            return false;
        }

        // Optionally, release the driver if the user is deleted
        if ($user->driver_id) {
            $this->driver->update(
                ['id' => $user->driver_id], 
                ['user_id' => null, 'updated_by' => $this->payload['requester'], 'updated_on' => date('Y-m-d H:i:s')]
            );
        }

        return true;
    }

    public function get_suggestions()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $keyword = $this->payload['keyword'] ?? '';
        $users   = $this->user->get_suggestions($keyword) ?: [];

        return $this->_create_response(SUCCESS, ['data' => ['users' => $users]]);
    }

    public function get_drivers_suggestions()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $keyword = $this->payload['keyword'] ?? '';
        
        $database = \Config\Database::connect();
        $drivers = $database->query("
            SELECT id, CONCAT(first_name, ' ', last_name) AS label
            FROM driver
            WHERE is_deleted = 0
              AND (first_name LIKE ? OR last_name LIKE ?)
            LIMIT 10
        ", ["%$keyword%", "%$keyword%"])->getResultArray() ?: [];

        return $this->_create_response(SUCCESS, ['data' => ['drivers' => $drivers]]);
    }
}