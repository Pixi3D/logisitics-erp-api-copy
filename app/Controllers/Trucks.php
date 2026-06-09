<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Truck;
use App\Models\Truck_attachment;

class Trucks extends MYT_Controller
{
    protected $truck;
    protected $truck_attachment;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->truck            = new Truck();
        $this->truck_attachment = new Truck_attachment();
        $this->db               = \Config\Database::connect();
    }

    /**
     * Get trucks (handles all, search, and details)
     */
    public function get()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $truck_id     = $this->payload['truck_id']     ?? null;
        $unit_code    = $this->payload['unit_code']    ?? null;
        $plate_number = $this->payload['plate_number'] ?? null;
        $status       = $this->payload['status']       ?? null;

        $trucks = $this->truck->get_details($truck_id, $unit_code, $plate_number, $status) ?: [];

        if (!$trucks) {
            $response_status = FAIL_NOT_FOUND;
            $response = ['No trucks found.'];
        } else {
            $response_status = SUCCESS;
            $response = ['data' => $trucks];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Create truck
     */
    public function create()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $this->db->transBegin();

        if (!$truck_id = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to add truck.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($truck_id, 'assets/trucks/', $this->payload['unit_code'])) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'truck_id' => $truck_id,
                'message'  => 'Truck added successfully.'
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
            'unit_code'    => $this->payload['unit_code'],
            'plate_number' => $this->payload['plate_number'],
            'truck_type'   => $this->payload['truck_type']   ?? null,
            'or_expiry'    => $this->payload['or_expiry']    ?? null,
            'color'        => $this->payload['color']        ?? null,
            'capacity'     => $this->payload['capacity']     ?? null,
            'km_per_liter' => $this->payload['km_per_liter'] ?? null,
            'status'       => $this->payload['status']       ?? 'active',
            'remarks'      => $this->payload['remarks']      ?? null,
            'added_by'     => $this->payload['requester'],
            'added_on'     => date('Y-m-d H:i:s'),
        ];

        if (!$truck_id = $this->truck->insert($values)) {
            $this->error_message = $this->truck->error();
            return false;
        }

        return $truck_id;
    }

    /**
     * Update truck
     */
    public function update()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $truck_id = $this->payload['truck_id'];
        $where    = ['id' => $truck_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$truck = $this->truck->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response = ['Truck not found.'];
        } elseif (!$this->_attempt_update($truck)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to update truck.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($truck_id, 'assets/trucks/', $this->payload['unit_code'])) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'truck_id' => $truck_id,
                'message'  => 'Truck updated successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt update
     */
    protected function _attempt_update($truck)
    {
        $values = [
            'unit_code'    => $this->payload['unit_code'],
            'plate_number' => $this->payload['plate_number'],
            'truck_type'   => $this->payload['truck_type']   ?? null,
            'or_expiry'    => $this->payload['or_expiry']    ?? null,
            'color'        => $this->payload['color']        ?? null,
            'capacity'     => $this->payload['capacity']     ?? null,
            'km_per_liter' => $this->payload['km_per_liter'] ?? null,
            'status'       => $this->payload['status']       ?? 'active',
            'remarks'      => $this->payload['remarks']      ?? null,
            'updated_by'   => $this->payload['requester'],
            'updated_on'   => date('Y-m-d H:i:s'),
        ];

        $where = ['id' => $truck->id];

        if (!$this->truck->update($where, $values)) {
            $this->error_message = $this->truck->error();
            return false;
        }

        return true;
    }

    /**
     * Delete truck
     */
    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $truck_id = $this->payload['truck_id'];
        $where    = ['id' => $truck_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$truck = $this->truck->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response = ['Truck not found.'];
        } elseif (!$this->_attempt_delete($truck_id)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to delete truck.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = ['message' => 'Truck deleted successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt delete
     */
    protected function _attempt_delete($truck_id)
    {
        $where  = ['id' => $truck_id];
        $values = [
            'is_deleted' => 1,
            'updated_by' => $this->payload['requester'],
            'updated_on' => date('Y-m-d H:i:s'),
        ];

        if (!$this->truck->update($where, $values)) {
            $this->error_message = $this->truck->error();
            return false;
        }

        return true;
    }

    /**
     * Change Status
     */
    public function change_status()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $truck_id = $this->payload['truck_id'];
        $status   = $this->payload['status'];

        $where  = ['id' => $truck_id, 'is_deleted' => 0];
        $values = [
            'status'     => $status,
            'updated_by' => $this->payload['requester'],
            'updated_on' => date('Y-m-d H:i:s'),
        ];

        if (!$this->truck->update($where, $values)) {
            $response_status = FAIL;
            $response        = ['Failed to update truck status.'];
        } else {
            $response_status = SUCCESS;
            $response        = ['message' => 'Truck status updated successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Upload attachments
     */
    public function _upload_attachments($truck_id, $path, $unit_code)
    {
        $files     = $this->request->getFileMultiple('attachments');
        $file_path = $path . $truck_id;
        $unit_code = preg_replace('/\s+/', '', $unit_code);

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
            $ext         = $file->getExtension();
            $mime_type   = $file->getMimeType();
            $file_type   = (strpos($client_name, 'cr_') === 0) ? 'CR' : 'OR';

            $display_name = $file_type === 'CR'
                ? 'cr_' . $unit_code . '_CR.' . $ext
                : $unit_code . '_OR.' . $ext;

            $where = ['truck_id' => $truck_id, 'file_name' => $display_name, 'is_deleted' => 0];

            if (empty($this->truck_attachment->select('', $where))) {
                $new_name = $file->getRandomName();
                $file->move($dir, $new_name);
                
                $data = [
                    'truck_id'  => $truck_id,
                    'file_name' => $display_name,
                    'file_type' => $file_type,
                    'file_path' => $file_path . '/' . $new_name,
                    'file_url'  => base_url($file_path . '/' . $new_name),
                    'mime'      => $mime_type,
                    'added_by'  => $this->payload['requester'],
                    'added_on'  => date('Y-m-d H:i:s'),
                ];

                if (!$this->truck_attachment->insert($data)) {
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

        $truck_id    = $this->payload['truck_id'];
        $where       = ['truck_id' => $truck_id, 'is_deleted' => 0];
        $attachments = $this->truck_attachment->select('', $where) ?: [];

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

        if (!$attachment = $this->truck_attachment->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response        = ['Attachment not found.'];
        } else {
            $values = [
                'is_deleted' => 1,
                'updated_by' => $this->payload['requester'],
                'updated_on' => date('Y-m-d H:i:s'),
            ];

            if (!$this->truck_attachment->update(['id' => $attachment_id], $values)) {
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
        $trucks  = $this->truck->get_suggestions($keyword) ?: [];

        $response_status = SUCCESS;
        $response        = ['data' => ['trucks' => $trucks]];

        return $this->_create_response($response_status, $response);
    }
}