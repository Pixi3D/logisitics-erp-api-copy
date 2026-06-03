<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Template_crud;

class Template_cruds extends MYT_Controller
{
    protected $request;
    protected $helpers = ['text'];

    /**
     * Constructor.
     */
    public function initController($request, $response, $logger)
    {
        // Use this to make selected functions public
        // Private apis require token, requester, and API, while public APIs don't require those things.
        $is_public = ['/template_cruds/create_multiple', '/template_cruds/create', '/template_cruds/get', '/template_cruds/update', '/template_cruds/delete'];
        $path = array_key_exists('PATH_INFO', $_SERVER) ? $_SERVER['PATH_INFO'] : $_SERVER['ORIG_PATH_INFO'];
        $this->public_page = in_array($path, $is_public)?true:false;
        // $this->public_page = true;
        parent::initController($request, $response, $logger);

        // Make page public upon development, makes dev's lives easier by bypassing log in
        // Make sure to change the enviroment upon deployment for security
        if($this->environment === 'development') {
            $this->public_page = true;
        }

        $this->_load_essentials();
    }

    /**
     * Load Pre-requisite Models, Config Files, and Libraries
     */
    protected function _load_essentials()
    {
        // Preload any models, libraries, etc, here.
        // $this->user = new User();

        // E.g.: $this->session = \Config\Services::session();
        $this->template_crud = new Template_crud();
        $this->validation = \Config\Services::validation();
        $this->db = \Config\Database::connect();
    }

    /**
     * Get template_crud
     */
    public function get()
    {
        $where = ['is_deleted = ' => 0];

        // To get all template_cruds, leave template_crud_id blank in the payload
        (array_key_exists('template_crud_id', $this->payload) && $this->payload['template_crud_id'])
            ? ($where['id ='] = $this->payload['template_crud_id']) 
            : null;

        foreach($this->template_crud->allowedFields AS $field) {
            if(!array_key_exists($field, $this->payload)) {
                continue;
            }
            $payload = $this->payload[$field];
            $operator = ' = ';
            $prefix = '';
            $sufix = '';

            $payload ? ($where[$field . $operator] = $prefix . $payload . $sufix) : null;
        }

        // To paginate the number of results, use page payload. Leave it blank otherwise.
        $page = (array_key_exists('page', $this->payload) && $this->payload['page'])?$this->payload['page'] : null;

        $template_cruds = $this->template_crud->get_details($where, $page)?:[];
        $size = count($this->template_crud->get_details($where))?:0;
        // $template_cruds = (!is_array($template_cruds) && !null)?[$template_cruds]:$template_cruds;

        if(!$template_cruds) {
            $response_status = FAIL_NOT_FOUND;
            $response = [
                'message' => 'No withSpace found.'
            ];
        } else {
            $response_status = SUCCESS;
            $response = [
                'size' => $size,
                'data' => $template_cruds
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Create multiple template_cruds
     * Can be used to create items for the template_crud
     */
    public function create_multiple()
    {
        $this->db->transBegin();

        if (!$template_crud_id = $this->_attempt_generate_multiple()) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = array_merge([
                "Failed to add template_crud",
            ], $this->validation_errors);

            if($this->error_message && array_key_exists('code', $this->error_message) && $this->error_message['code'] === 1062) {
                $response[] = 'Duplcate error. Make sure unique fields have unique values.';
            }

        } elseif ($template_crud_id === "validation_error") {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = $this->validation_errors;
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'template_crud_id' => $template_crud_id,
                'message'    => 'Lab results created successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt to update multiple with foreign key
     * Update means updating an existing input, Create means inserting a new input, Generate combines the two
     * You can use this function to create items of template_crud
     */
    private function _attempt_generate_multiple($table = 'template_crud', $template_crud_id = null)
    {
        // Count determines the number of name
        $field_name = $this->$table->allowedFields[1];
        $count = (array_key_exists($field_name, $this->payload) && $this->payload[$field_name]) ? count($this->payload[$field_name]) : 0;

        if($count === 0) {
            $this->error_message = ["No " . $table . " added."];
            return false;
        }

        $data = [];
        for($i = 0; $i < $count; $i++) {
            $values = [
                'added_by'              => $this->payload['requester'],
                'added_on'              => date('Y-m-d H:i:s'),
            ];

            foreach($this->$table->allowedFields AS $field) {
                if(!array_key_exists($field, $this->payload)) {
                    continue;
                }

                if($field === 'template_crud_id') {
                    $values[$field] = $this->payload['template_crud_id']?:null;
                } else {
                    $values[$field] = $this->payload[$field][$i]?:null;
                }
            }

            // Manually add/modify the fields here
            // $values['field_name'] => 'value';

            $values[$table . '_id'] = (array_key_exists($table . '_id', $this->payload) && $this->payload[$table . '_id'] && array_key_exists($i, $this->payload[$table . '_id'])) ? $this->payload[$table . '_id'][$i] : null;
            $data[] = $values;
        }

        foreach($data AS $data_val) {
            foreach($this->$table->allowedFields AS $field) {
                if(!array_key_exists($field, $this->payload)) {
                    continue;
                }
                $this->payload[$field] = $data_val[$field];
            }
            $this->payload[$table . '_id'] = $data_val[$table . '_id'];

            if(array_key_exists($table . '_id', $this->payload) && $this->payload[$table . '_id']) {
                if (!$this->_validation_check($table . 's_update')) {
                    return false;
                }

                if (!$this->_attempt_update($this->payload[$table . '_id'], $table)) {
                    return false;
                }
            } else {
                if (!$this->_validation_check($table . 's_create')) {
                    return false;
                }

                if (!$this->_attempt_create($table)) {
                    return false;
                }
            }

        }

        return true;
    }

    /**
     * Delete template_cruds
     */
    public function delete($id = null)
    {
        $response_status = SUCCESS;
        $template_crud_id = $this->payload['template_crud_id'];

        $where = ['id' => $template_crud_id, 'is_deleted' => 0];

        $this->db->transBegin();

        if (!$template_crud = $this->template_crud->select('', $where, 1)) {
            $this->db->transRollback();
            $response_status = FAIL_NOT_FOUND;
            $response = [
                'capitalWithSpace is not found.',
            ];
        } elseif (!$this->_attempt_delete($template_crud_id)) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = [
                'capitalWithSpace is not deleted.'
            ];
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'message' => 'capitalWithSpace is deleted.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt delete
     */
    protected function _attempt_delete($template_crud_id)
    {
        $where = ['id' => $template_crud_id];
        $values = [
            'is_deleted' => 1,
            'updated_by' => array_key_exists('requester', $this->payload) ? $this->payload['requester'] : 0,
            'updated_on' => date('Y-m-d H:i:s')
        ];

        if (!$this->template_crud->update($where, $values)) {
            $this->error_message = $this->template_crud->error();
            return false;
        }

        return true;
    }

    /**
     * Update template_crud
     */
    public function update()
    {
        if (!$this->_validation_check('template_cruds_update') || !$this->custom_validations('update')) {
            return $this->_create_response(FAIL, $this->validation_errors);
        }

        $template_crud_id = $this->payload['template_crud_id'];
        $where = [
                    'id' => $template_crud_id, 
                    'is_deleted' => 0
                ];

        $this->db->transBegin();

        if (!$template_crud = $this->template_crud->select('', $where, 1)) {
            $response_status = FAIL_NOT_FOUND;
            $response = [
                'capitalWithSpace is not found.'
            ];
        } elseif (!$this->_attempt_update($template_crud['id'], 'template_crud')) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = [
                'Failed to update withSpace.',
            ];

            if($this->error_message && array_key_exists('code', $this->error_message) && $this->error_message['code'] === 1062) {
                $response[] = 'capitalWithSpace for that patient already exists.';
            }
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'template_crud_id' => $template_crud_id,
                'message' => 'capitalWithSpace updated successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt update
     */
    protected function _attempt_update($id, $table = 'template_crud')
    {
        $values = [
            'updated_by' => array_key_exists('requester', $this->payload) ? $this->payload['requester'] : 0,
            'updated_on' => date('Y-m-d H:i:s')
        ];

        // This iterates over each necessary field
        // $this->template_crud->allowedFields is declared at the top of the model
        foreach($this->$table->allowedFields AS $field) {
            if(!array_key_exists($field, $this->payload)) {
                continue;
            }
            $values[$field] = $this->payload[$field]!=''?$this->payload[$field]:null;
        }

        // Manually add/modify the fields here
        // $values['field_name'] => 'value';

        $where = ['id' => $id];

        if (!$this->$table->update($where, $values)) {
            $this->error_message = $this->$table->error();
            return false;
        }
        return true;
    }

    /**
     * Upload Attachments
     */
    public function _upload_attachments($template_crud_id, $path)
    {
        // Skip delete if front end sends attachment id
        if(array_key_exists('attachment_ids', $this->payload) && $this->payload['attachment_ids']) {
            if(!($this->payload['attachment_ids'][0] === "null" || $this->payload['attachment_ids'][0] === "undefined" || $this->payload['attachment_ids'][0] === "" || $this->payload['attachment_ids'][0] === null || empty($this->payload['attachment_ids']))) {
                return true;
            }
        }

        $files = $this->request->getFileMultiple('attachments');
        $file_path = $path.$template_crud_id;
        // Uncomment this to add randomize naming
        // $unique_name = substr("abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ", mt_rand(0, 51), 1).substr(md5(time()), 1);
        $unique_name = "";

        if (!empty($files)) {
            $path = $file_path . '/';

            if (!is_dir($path)) {
                mkdir($path, 0755, true);
                write_file($path . 'index.html', 'Directory access is forbidden.');
            }

            foreach ($files as $i => $file) {
                $sourcePath = $file->getPath();
                $destinationPath = $path;

                if (!in_array($file->getExtension(), ['pdf', 'png', 'jpeg', 'jpg'])) {
                    return false;
                }

                $file_name = $unique_name."_".$file->getName();
                $max_file_size = 5 * 1024 * 1024; // 5 MB in bytes
            
                if ($file->getSize() > $max_file_size) {
                    return false;
                }

                if ($file->isValid() && !$file->hasMoved()) {
                    $currentDateTime = date('Y-m-d - H-i-s');
                    // $file_extension = $file->getExtension();
                    $file_name = $currentDateTime . ' ' . $file->getName();
                    $mime_type = $file->getMimeType();

                    $file->move($path, $file_name);
                    $data = [
                        'template_crud_id' => $template_crud_id,
                        'file_name' => $file_name,
                        'file_path' => $file_path,
                        'file_url' => base_url($file_path . '/' . $file_name),
                        'mime' => $mime_type,
                        'added_by' => array_key_exists('requester', $this->payload)?$this->payload['requester']:0,
                        'added_on' => date('Y-m-d H:i:s')
                    ];

                    if (!$this->template_crud_attachment->insert($data)) {
                        return false;
                    }
                }

            }
        } else {
            return false;
        }

        return true;
    }

    /**
     * Create template_crud
     */
    public function create()
    {
        if (!$this->_validation_check('template_cruds_create') || !$this->custom_validations('create')) {
            return $this->_create_response(FAIL, $this->validation_errors);
        }

        $this->db->transBegin();

        if (!$template_crud_id = $this->_attempt_create('template_crud')) {
            $this->db->transRollback();
            $response_status = FAIL;
            $response = [
                "Failed to add withSpace.",
            ];

            if($this->error_message && array_key_exists('code', $this->error_message) && $this->error_message['code'] === 1062) {
                $response[] = 'capitalWithSpace for that patient already exists.';
            }
        } else {
            $this->db->transCommit();
            $response_status = SUCCESS;
            $response = [
                'template_crud_id' => $template_crud_id,
                'message' => 'capitalWithSpace added successfully.'
            ];
        }

        return $this->_create_response($response_status, $response);
    }

    /**
     * Attempt to create a template_crud
     */
    private function _attempt_create($table = 'template_crud')
    {
        $values = [
            'added_by' => array_key_exists('requester', $this->payload) ? $this->payload['requester'] : 0,
            'added_on' => date('Y-m-d H:i:s'),
        ];

        foreach($this->$table->allowedFields AS $field) {
            if(!array_key_exists($field, $this->payload)) {
                continue;
            }
            $values[$field] = $this->payload[$field]!=''?$this->payload[$field]:null;
        }

        // Manually add/modify the fields here
        // $values['field_name'] = 'value';

        if (!$id = $this->$table->insert($values)) {
            $this->error_message = $this->$table->error();
            return false;
        }

        return $id;
    }

    /**
    * Check duplicate
    */
    protected function _has_duplicate($table, $where, $id = null)
    {
        $id?($where['id <>'] = $id):null;

        return ($this->$table->select('', $where, 1) ? true : false);
    }

    public function custom_validations($validation_name) {
        $is_valid = true;
        switch($validation_name) {
            case 'create' || 'update':
                $key = 'template_crud_id';
                $id = array_key_exists($key, $this->payload)?$this->payload[$key]:null;

                // Put your custom validations here
                // If that validation can be applied to other modules, add it to MYT Custom Rules
        }
        return $is_valid;
    }
}
