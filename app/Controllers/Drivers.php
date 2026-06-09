<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Driver;
use App\Models\Driver_attachment;

class Drivers extends MYT_Controller
{
    protected $driver;
    protected $driver_attachment;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->driver            = new Driver();
        $this->driver_attachment = new Driver_attachment();
        $this->db                = \Config\Database::connect();
    }

    /**
     * Get drivers (handles all, search, and details)
     */
    public function get()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $driver_id      = $this->payload['driver_id']      ?? null;
        $name           = $this->payload['name']           ?? null;
        $license_number = $this->payload['license_number'] ?? null;
        $status         = $this->payload['status']         ?? null;

        $drivers = $this->driver->get_details($driver_id, $name, $license_number, $status) ?: [];

        if (!$drivers) {
            $response_status = FAIL_NOT_FOUND;
            $response = ['No drivers found.'];
        } else {
            $response_status = SUCCESS;
            $response = ['data' => $drivers];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Create driver
     */
    public function create()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $this->db->transBegin();

        if (!$driver_id = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to add driver.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($driver_id, 'assets/drivers/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments. Make sure you have the correct file type, and file does not exceed 5 megabytes.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'driver_id' => $driver_id,
                'message'   => 'Driver added successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt create
     */
    private function _attempt_create()
    {
        $values = [
            'first_name'                     => $this->payload['first_name'],
            'middle_name'                    => $this->payload['middle_name']                    ?? null,
            'last_name'                      => $this->payload['last_name'],
            'suffix'                         => $this->payload['suffix']                         ?? null,
            'birthdate'                      => $this->payload['birthdate']                      ?? null,
            'gender'                         => $this->payload['gender']                         ?? null,
            'civil_status'                   => $this->payload['civil_status']                   ?? null,
            'nationality'                    => $this->payload['nationality']                    ?? null,
            'religion'                       => $this->payload['religion']                       ?? null,
            'email'                          => $this->payload['email']                          ?? null,
            'contact_number'                 => $this->payload['contact_number']                 ?? null,
            'address'                        => $this->payload['address']                        ?? null,
            'emergency_contact_name'         => $this->payload['emergency_contact_name']         ?? null,
            'emergency_contact_number'       => $this->payload['emergency_contact_number']       ?? null,
            'emergency_contact_relationship' => $this->payload['emergency_contact_relationship'] ?? null,
            'emergency_contact_address'      => $this->payload['emergency_contact_address']      ?? null,
            'license_number'                 => $this->payload['license_number']                 ?? null,
            'license_expiry'                 => $this->payload['license_expiry']                 ?? null,
            'sss_number'                     => $this->payload['sss_number']                     ?? null,
            'pagibig_number'                 => $this->payload['pagibig_number']                 ?? null,
            'philhealth_number'              => $this->payload['philhealth_number']              ?? null,
            'tin_number'                     => $this->payload['tin_number']                     ?? null,
            'status'                         => 'active',
            'added_by'                       => $this->payload['requester'],
            'added_on'                       => date('Y-m-d H:i:s'),
        ];

        if (!$driver_id = $this->driver->insert($values)) {
            $this->error_message = $this->driver->error();
            return false;
        }

        return $driver_id;
    }

    /**
     * Update driver
     */
    public function update()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $driver_id = $this->payload['driver_id'];
        $where     = ['id' => $driver_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$driver = $this->driver->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response = ['Driver not found.'];
        } elseif (!$this->_attempt_update($driver)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to update driver.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($driver_id, 'assets/drivers/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'driver_id' => $driver_id,
                'message'   => 'Driver updated successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt update
     */
    protected function _attempt_update($driver)
    {
        $values = [
            'first_name'                     => $this->payload['first_name'],
            'middle_name'                    => $this->payload['middle_name']                    ?? null,
            'last_name'                      => $this->payload['last_name'],
            'suffix'                         => $this->payload['suffix']                         ?? null,
            'birthdate'                      => $this->payload['birthdate']                      ?? null,
            'gender'                         => $this->payload['gender']                         ?? null,
            'civil_status'                   => $this->payload['civil_status']                   ?? null,
            'nationality'                    => $this->payload['nationality']                    ?? null,
            'religion'                       => $this->payload['religion']                       ?? null,
            'email'                          => $this->payload['email']                          ?? null,
            'contact_number'                 => $this->payload['contact_number']                 ?? null,
            'address'                        => $this->payload['address']                        ?? null,
            'emergency_contact_name'         => $this->payload['emergency_contact_name']         ?? null,
            'emergency_contact_number'       => $this->payload['emergency_contact_number']       ?? null,
            'emergency_contact_relationship' => $this->payload['emergency_contact_relationship'] ?? null,
            'emergency_contact_address'      => $this->payload['emergency_contact_address']      ?? null,
            'license_number'                 => $this->payload['license_number']                 ?? null,
            'license_expiry'                 => $this->payload['license_expiry']                 ?? null,
            'sss_number'                     => $this->payload['sss_number']                     ?? null,
            'pagibig_number'                 => $this->payload['pagibig_number']                 ?? null,
            'philhealth_number'              => $this->payload['philhealth_number']              ?? null,
            'tin_number'                     => $this->payload['tin_number']                     ?? null,
            'status'                         => $this->payload['status']                         ?? 'active',
            'updated_by'                     => $this->payload['requester'],
            'updated_on'                     => date('Y-m-d H:i:s'),
        ];

        $where = ['id' => $driver->id];

        if (!$this->driver->update($where, $values)) {
            $this->error_message = $this->driver->error();
            return false;
        }

        return true;
    }

    /**
     * Delete driver
     */
    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $driver_id = $this->payload['driver_id'];
        $where     = ['id' => $driver_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$driver = $this->driver->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response = ['Driver not found.'];
        } elseif (!$this->_attempt_delete($driver_id)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to delete driver.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = ['message' => 'Driver deleted successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt delete
     */
    protected function _attempt_delete($driver_id)
    {
        $where  = ['id' => $driver_id];
        $values = [
            'is_deleted' => 1,
            'updated_by' => $this->payload['requester'],
            'updated_on' => date('Y-m-d H:i:s'),
        ];

        if (!$this->driver->update($where, $values)) {
            $this->error_message = $this->driver->error();
            return false;
        }

        return true;
    }

    /**
     * Upload attachments
     */
    public function _upload_attachments($driver_id, $path)
    {
        $files     = $this->request->getFileMultiple('attachments');
        $file_path = $path . $driver_id;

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

            if (!in_array($file->getExtension(), ['png', 'jpeg', 'jpg', 'pdf'])) {
                return false;
            }
    
            if ($file->getSize() > 5 * 1024 * 1024) {
                return false;
            }

            $file_name = $file->getName();
            $mime_type = $file->getMimeType();
            $where     = ['driver_id' => $driver_id, 'file_name' => $file_name, 'is_deleted' => 0];

            if (empty($this->driver_attachment->select('', $where))) {
                $file->move($dir, $file_name);
                $data = [
                    'driver_id' => $driver_id,
                    'file_name' => $file_name,
                    'file_path' => $file_path,
                    'file_url'  => base_url($file_path . '/' . $file_name),
                    'mime'      => $mime_type,
                    'added_by'  => $this->payload['requester'],
                    'added_on'  => date('Y-m-d H:i:s'),
                ];

                if (!$this->driver_attachment->insert($data)) {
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

        $driver_id   = $this->payload['driver_id'];
        $where       = ['driver_id' => $driver_id, 'is_deleted' => 0];
        $attachments = $this->driver_attachment->select('', $where) ?: [];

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

        if (!$attachment = $this->driver_attachment->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response        = ['Attachment not found.'];
        } else {
            $values = [
                'is_deleted' => 1,
                'updated_by' => $this->payload['requester'],
                'updated_on' => date('Y-m-d H:i:s'),
            ];

            if (!$this->driver_attachment->update(['id' => $attachment_id], $values)) {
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

        $keyword = $this->payload['keyword'] ?? '';
        $drivers = $this->driver->get_suggestions($keyword) ?: [];

        $response_status = SUCCESS;
        $response        = ['data' => ['drivers' => $drivers]];

        return $this->_create_response($response_status, $response);
    }
}