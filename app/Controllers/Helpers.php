<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Helper;
use App\Models\Helper_attachment;

class Helpers extends MYT_Controller
{
    protected $helper;
    protected $helper_attachment;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        helper(['filesystem', 'text']);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->helper            = new Helper();
        $this->helper_attachment = new Helper_attachment();
        $this->db                = \Config\Database::connect();
    }

    /**
     * Get helpers
     */
    public function get()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $helper_id = $this->payload['helper_id'] ?? null;

        $helpers = $this->helper->get_details($helper_id) ?: [];

        if (!$helpers) {
            $response_status = FAIL_NOT_FOUND;
            $response = ['No helpers found.'];
        } else {
            $response_status = SUCCESS;
            $response = ['data' => $helpers];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Create helper
     */
    public function create()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $this->db->transBegin();

        if (!$helper_id = $this->_attempt_create()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to add helper.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($helper_id, 'assets/helpers/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments. Make sure you have the correct file type, and file does not exceed 5 megabytes.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'helper_id' => $helper_id,
                'message'   => 'Helper added successfully.'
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
            'sss_number'                     => $this->payload['sss_number']                     ?? null,
            'pagibig_number'                 => $this->payload['pagibig_number']                 ?? null,
            'philhealth_number'              => $this->payload['philhealth_number']              ?? null,
            'tin_number'                     => $this->payload['tin_number']                     ?? null,
            'status'                         => 'active',
            'added_by'                       => $this->payload['requester'],
            'added_on'                       => date('Y-m-d H:i:s'),
        ];

        if (!$helper_id = $this->helper->insert($values)) {
            $this->error_message = $this->helper->error();
            return false;
        }

        return $helper_id;
    }

    /**
     * Update helper
     */
    public function update()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $helper_id = $this->payload['helper_id'];
        $where     = ['id' => $helper_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$helper = $this->helper->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response = ['Helper not found.'];
        } elseif (!$this->_attempt_update($helper)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to update helper.'];
        } elseif (($this->request->getFileMultiple('attachments') ? true : false) && !$this->_upload_attachments($helper_id, 'assets/helpers/')) {
            $this->db->transRollback();
            return $this->fail(['response' => 'Failed to upload attachments.', 'status' => 'error']);
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'helper_id' => $helper_id,
                'message'   => 'Helper updated successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt update
     */
    protected function _attempt_update($helper)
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
            'sss_number'                     => $this->payload['sss_number']                     ?? null,
            'pagibig_number'                 => $this->payload['pagibig_number']                 ?? null,
            'philhealth_number'              => $this->payload['philhealth_number']              ?? null,
            'tin_number'                     => $this->payload['tin_number']                     ?? null,
            'status'                         => $this->payload['status']                         ?? 'active',
            'updated_by'                     => $this->payload['requester'],
            'updated_on'                     => date('Y-m-d H:i:s'),
        ];

        $where = ['id' => $helper->id];

        if (!$this->helper->update($where, $values)) {
            $this->error_message = $this->helper->error();
            return false;
        }

        return true;
    }

    /**
     * Delete helper
     */
    public function delete()
    {
        if (($response = $this->_api_validation()) !== true) {
            return $response;
        }

        $helper_id = $this->payload['helper_id'];
        $where     = ['id' => $helper_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$helper = $this->helper->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response = ['Helper not found.'];
        } elseif (!$this->_attempt_delete($helper_id)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = ['Failed to delete helper.'];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = ['message' => 'Helper deleted successfully.'];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt delete
     */
    protected function _attempt_delete($helper_id)
    {
        $where  = ['id' => $helper_id];
        $values = [
            'is_deleted' => 1,
            'updated_by' => $this->payload['requester'],
            'updated_on' => date('Y-m-d H:i:s'),
        ];

        if (!$this->helper->update($where, $values)) {
            $this->error_message = $this->helper->error();
            return false;
        }

        return true;
    }

    /**
     * Upload attachments
     */
    public function _upload_attachments($helper_id, $path)
    {
        $files     = $this->request->getFileMultiple('attachments');
        $file_path = $path . $helper_id;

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
            $where     = ['helper_id' => $helper_id, 'file_name' => $file_name, 'is_deleted' => 0];

            if (empty($this->helper_attachment->select('', $where))) {
                $file->move($dir, $file_name);
                $data = [
                    'helper_id' => $helper_id,
                    'file_name' => $file_name,
                    'file_path' => $file_path,
                    'file_url'  => base_url($file_path . '/' . $file_name),
                    'mime'      => $mime_type,
                    'added_by'  => $this->payload['requester'],
                    'added_on'  => date('Y-m-d H:i:s'),
                ];

                if (!$this->helper_attachment->insert($data)) {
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

        $helper_id   = $this->payload['helper_id'];
        $where       = ['helper_id' => $helper_id, 'is_deleted' => 0];
        $attachments = $this->helper_attachment->select('', $where) ?: [];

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

        if (!$attachment = $this->helper_attachment->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response        = ['Attachment not found.'];
        } else {
            $values = [
                'is_deleted' => 1,
                'updated_by' => $this->payload['requester'],
                'updated_on' => date('Y-m-d H:i:s'),
            ];

            if (!$this->helper_attachment->update(['id' => $attachment_id], $values)) {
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
        $helpers = $this->helper->get_suggestions($keyword) ?: [];

        $response_status = SUCCESS;
        $response        = ['data' => ['helpers' => $helpers]];

        return $this->_create_response($response_status, $response);
    }
}