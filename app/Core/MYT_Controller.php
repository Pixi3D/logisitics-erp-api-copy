<?php

namespace App\Controllers;

namespace App\Core;

use CodeIgniter\API\ResponseTrait;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;

/**
 * MYT Controller Class
 *
 * @package       MYT
 * @subpackage    Application
 * @category      Core
 * @author        MYT SoftDev Solutions, Inc.
 * @link          http://mytsoftdevsolutions.com
 */
abstract class MYT_Controller extends Controller
{
    /**
     * Response traits
     */
    use ResponseTrait;

    /**
     * Error
     */
    protected $_error;

    /**
     * API payload
     */
    protected $payload;

    /**
     * Page meta
     */
    protected $router;

    protected $validation;
    protected $validation_errors;

    protected $api_log_id;
    protected $environment;
    protected $public_page               = false;
    protected $enable_payload_encryption = true;
    protected $login_access = 'User';

    protected $error_message;
    protected $api_log;
    protected $api_response;

    /**
     * Database connection
     */
    protected $db;

    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var array
     */
    protected $helpers = [];

    /**
     * Constructor
     *
     * @access public
     */
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        //load services
        $this->router     = \Config\Services::router();
        $this->request    = \Config\Services::request();
        $this->validation = \Config\Services::validation();

        $this->environment       = getenv('CI_ENVIRONMENT');
        $this->validation_errors = null;

        // Use $this->payload instead of using $this->request->getVar()
        // if ($this->environment === 'development') {
            $this->payload = (array) $this->request->getVar();
        // } elseif ($this->environment === 'production') {
        //     $this->payload = $this->_decrypt_payload();
        // }

        // load models
        $separate_db_connection = db_connect();
        $this->api_log          = model("App\Models\Api_log", true, $separate_db_connection);
        $this->api_response     = model("App\Models\Api_response", true, $separate_db_connection);

        //load helpers
        helper(['language']);
    }

    /**
     * Remap function is called every before entering a method
     * API validation is transferred here because "return" is not
     * allowed in initController as per Codeigniter documentation
     */
    public function _remap($method, ...$params)
    {
        //if ($this->environment === 'development' && !$this->public_page) {
            if (!$this->api_log_id = $this->_api_log()) {
                return $this->_create_response(FAIL_SERVER_ERROR, ['message' => 'Unable to save logs. Please try again.']);
            }
        //}

        if (!$this->public_page) {
            $validation_result = $this->_api_validation();
            if ($validation_result !== true) {
                return $validation_result;
            }

        }

        if (method_exists($this, $method)) {
            return $this->{$method}(...$params);
        }

        throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
    }

    /**
     * Api Log
     * @access private
     *
     * only for development ENVIRONMENT
     * acceptable methods GET and POST
     */
    private function _api_log()
    {
        $_controller = $this->router->controllerName();
        $_method     = $this->router->methodName();
        $ip          = $_SERVER['REMOTE_ADDR'];
        $latitude    = $this->request->getHeaderLine('latitude') ?: null;
        $longitude   = $this->request->getHeaderLine('longitude') ?: null;
        $_payload    = json_encode($this->payload);

        $values = [
            'controller'    => $_controller,
            'method'        => $_method,
            'ip_address'    => $ip,
            'signature'     => $this->request->getVar('signature'),
            'latitude'      => $latitude,
            'longitude'     => $longitude,
            'data_received' => $_payload,
            'requested_by'  => !empty($this->payload['requester']) ? $this->payload['requester'] : 0,
            'requested_on'  => date('Y-m-d H:i:s'),
        ];

        if (!$api_log_id = $this->api_log->insert($values)) {
            return false;
        } else {
            return $api_log_id;
        }
    }

    /**
     * Api Validation
     */
    protected function _api_validation()
    {

        $date_today   = new \DateTime ();
        $api_key      = $this->request->getHeaderLine('API-KEY');
        $latitude     = $this->request->getHeaderLine('latitude') ?: null;
        $longitude    = $this->request->getHeaderLine('longitude') ?: null;
        $requested_by = $this->request->getVar('requester');
        $token        = $this->request->getVar('token');

        if ($api_key !== API_KEY) {
            $response = ['message' => 'Invalid API KEY'];
            return $this->_create_response(FAIL_UNAUTHORIZED, $response);
        }

        // if (empty($latitude) || empty($longitude)) {
        //     $response = ['message' => 'Invalid lat & long'];
        //     return $this->_create_response(FAIL_UNAUTHORIZED, $response);
        // }

        //Check requester token and token expiry validity
        $user = model("App\Models\\" . ucfirst($this->login_access));
        $requester = $user->select('', ['id' => $requested_by, 'token' => $token], 1);

        if (empty($requester)) {
            $response = ['message' => 'Invalid Requester'];
            return $this->_create_response(FAIL_UNAUTHORIZED, $response);
        }

        $token_expiry = new \DateTime ($requester->token_expiry);
        if ($requester->token !== $token) {
            $response = ['message' => 'Invalid Auth token'];
            return $this->_create_response(FAIL_UNAUTHORIZED, $response);
        } elseif ($token_expiry < $date_today) {
            $response = ['message' => 'Invalid Auth token'];
            return $this->_create_response(FAIL_UNAUTHORIZED, $response);
        }

        return true;
    }

    /**
     * Response Creator
     * @param string $status response trait code SUCCESS = 200, FAIL_UNAUTHORIZED = 401, FAIL = 400 or FAIL_NOT_FOUND = 404
     * @param array $data_response array of response
     * @access protected
     * @return   array
     * log api response only for development ENVIRONMENT
     */
    protected function _create_response($status, $data_response)
    {
        $response = null;
        if (is_array($data_response) || is_object($data_response)) {
            if ($status === SUCCESS) {
                $response = $this->respond($data_response);
            } elseif ($status === FAIL_UNAUTHORIZED) {
                $data_response = ['error_messages' => $data_response];
                $response      = $this->fail($data_response, $status);
            } elseif ($status === FAIL) {
                $data_response = ['error_messages' => $data_response];
                $response      = $this->fail($data_response);
            } elseif ($status === FAIL_NOT_FOUND) {
                $data_response = ['error_messages' => $data_response];
                $response      = $this->fail($data_response, $status);
            } elseif ($status === FAIL_SERVER_ERROR) {
                $data_response = ['error_messages' => $data_response];
                $response      = $this->fail($data_response, $status);
            }
        } else {
            $this->_throw_exception('Error: Data returned to client is not in an array/object form.');
        }

        //if ($this->environment === 'development' and !$this->public_page) {

            $values = [
                'api_log_id'   => $this->api_log_id,
                'response'     => json_encode($data_response),
                'status'       => $status,
                'responded_on' => date('Y-m-d H:i:s'),
            ];

            if (!$this->api_response->insert($values)) {
                $response = $this->fail(['error_messages' => ['Server error.']], $status);
            }
        //}

        return $response;
    }

    /**
     * Decrypt signature sent by frontend
     * Format of the signature: <length of string payload>_<signature>
     * @access private
     */
    private function _decrypt_payload()
    {
        // $key = hex2bin("0123456789abcdef0123456789abcdef");
        // $iv = hex2bin("abcdef9876543210abcdef9876543210");
        $key = '0123456789abcdef';
        $iv  = 'abcdef9876543210';

        $signature         = $this->request->getVar('signature');
        $signature_details = explode('_', $signature);
        $signature         = $signature_details[1];
        $payload_length    = $signature_details[0];

        $value     = openssl_decrypt($signature, 'AES-128-CBC', $key, OPENSSL_ZERO_PADDING, $iv);
        $value     = substr($value, 0, $payload_length);
        $decrypted = json_decode($value);
        $decrypted = (array) $decrypted;

        return $decrypted;
    }

    /**
     * Convert base64 to jpeg and save file to server
     */
    protected function _base_64_upload($field_name, $unique_id)
    {
        $upload_path = FCPATH . $field_name . '/' . $unique_id . '/';

        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $filenames = [];

        $files = $this->request->getVar($field_name) ?: [];

        foreach ($files as $base64) {
            $filename = $field_name . '-' . $this->requested_by . '-' . time() . '.jpg';
            if (!$this->_base64_to_jpeg($base64, $filename, $upload_path)) {
                return false;
            }

            $filenames[] = $filename;
        }

        return $filenames;
    }

    /**
     * Save JSON file to server
     */
    protected function _multipart_form_data_upload($field_name, $unique_id)
    {
        $upload_path = FCPATH . $field_name . '/' . $unique_id . '/';

        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $filenames = [];

        $files = $this->request->getFiles();
        foreach ($files[$field_name] as $file) {
            $filename    = $file->getClientName();
            $filenames[] = $filename;

            if (!$file->hasMoved()) {
                $filepath = FCPATH . $field_name . '/' . $unique_id . '/';
                $file->store($filepath, $filename);
            }
        }

        return $filenames;
    }

    /**
     * Convert base 64 to image
     */
    private function _base64_to_jpeg($base64_string, $output_file, $filepath)
    {
        // open the output file for writing
        $ifp = fopen($filepath . $output_file, 'wb');

        // split the string on commas
        // $data[ 0 ] == "data:image/png;base64"
        // $data[ 1 ] == <actual base64 string>
        $data = explode(',', $base64_string);

        // we could add validation here with ensuring count( $data ) > 1
        if (count($data) < 2 or !fwrite($ifp, base64_decode($data[1]))) {
            return false;
        }

        // clean up the file resource
        fclose($ifp);

        return true;
    }

    /**
     * Input validation using Codeigniter 4 validation library
     * @access protected
     * @param string rule group declared in app/Config/Validation.php
     */
    protected function _validation_check($rule_group)
    {
        if (!$this->validation->run($this->payload, $rule_group)) {
            $errors                  = $this->validation->getErrors();
            $this->validation_errors = [];

            foreach ($errors as $error) {
                $this->validation_errors[] = $error;
            }

            return false;
        }
        return true;
    }

    /**
     * Generate token every user login
     * This gets removed after the user logs-out
     * @access protected
     */
    protected function _generate_token($length)
    {
        $chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789abcdefghijklmnopqrstuvwxyz";
        $size  = strlen($chars);
        $token = '';
        for ($i = 0; $i < $length; $i++) {
            $str = $chars[rand(0, $size - 1)];
            $token .= $str;
        }
        return $token;
    }

    /**
     * Custom throw of exception
     * @access private
     */
    private function _throw_exception($message)
    {
        $backtrace = debug_backtrace();
        $caller    = array_shift($backtrace);

        throw new \ErrorException ($message, 0, 5, $caller['file'], $caller['line']);
    }

    /**
     * Create triggers
     * @access private
     */
    private function _create_triggers()
    {
        $upload_path = FCPATH . 'public';

        if (!file_exists($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $filename = 'columns_' . uniqid() . '.csv';

        $file = $this->request->getFile('columns');
        $file->store('../../public', $filename);

        // based on an excel file
        // assume, $data variable contains all data inside excel
        $reader = new \PhpOffice\PhpSpreadsheet\Reader\Csv();

        $spreadsheet = $reader->load(FCPATH . 'public/' . $filename);
        $sheet = $spreadsheet->getSheet(0)->toArray();

        $column_sql = "IF (NEW.NAME_OF_COLUMN <> OLD.NAME_OF_COLUMN) THEN INSERT INTO trail SET source_id = OLD.id, table_name = 'NAME_OF_TABLE', col_name = 'NAME_OF_COLUMN', old_value = OLD.NAME_OF_COLUMN, new_value = NEW.NAME_OF_COLUMN, added_by = NEW.updated_by, added_on = NEW.updated_on; END IF;";

        $parent_trigger_queries = [];
        $trigger_create_queries = [];

        foreach ($sheet as $index => $datum) {

            $current_column_sql = $column_sql;

            if ($index == 0) continue;
            if (in_array($datum[0], ['webapp_log', 'webapp_response'])) continue;
            if (in_array($datum[1], ['id', 'added_by', 'added_on', 'updated_by', 'updated_on', 'is_deleted'])) continue;

            // $datum[0] is the table name
            // $datum[1] is the column name

            $current_column_sql = str_replace('NAME_OF_TABLE', $datum[0], $current_column_sql);
            $current_column_sql = str_replace('NAME_OF_COLUMN', $datum[1], $current_column_sql);

            if (array_key_exists($datum[0], $trigger_create_queries)) {

                $trigger_create_queries[$datum[0]] .= " $current_column_sql";
                $parent_trigger_queries[$datum[0]] = "DELIMITER $$ CREATE TRIGGER {$table_name}_after_update AFTER UPDATE ON {$table_name} FOR EACH ROW BEGIN {$trigger_create_queries[$datum[0]]} END $$ DELIMITER ;";

            } else {
                $table_name = $datum[0];

                $trigger_create_queries[$datum[0]] = " $current_column_sql";
                $parent_trigger_queries[$datum[0]] = "DELIMITER $$ CREATE TRIGGER {$table_name}_after_update AFTER UPDATE ON {$table_name} FOR EACH ROW BEGIN {$trigger_create_queries[$datum[0]]} END $$ DELIMITER ;";
            }

            $trigger_create_query = <<<EOT

EOT;
        }

        return array_values($parent_trigger_queries);
    }

    /**
     * Error msg
     * @return   string
     * @access protected
     */
    protected function _error_msg()
    {
        switch ($this->_error) {
            case is_array($this->_error):
                $errorMessages = '';
                foreach ($this->_error as $error) {
                    $errorMessages .= $error . '</br>'; // Concatenate errors
                }
                return '<p>' . $errorMessages . '</p>';

            default:
                if (!empty($this->_error)) {
                    $errorMessage = lang('error_messages.' . $this->_error);
                    return !empty($errorMessage) ? $errorMessage : $this->_error;
                } else {
                    return null;
                }
        }
    }

     /**
     * Decrypt data
     * @return   string
     * @access protected
     */
    protected function _decrypt_data($encrypted_data)
    {
        $cipher = 'aes-256-cbc';

        // Split the encrypted data and IV
        list($encrypted_value, $iv) = explode('::', base64_decode($encrypted_data), 2);

        // Decrypt the value
        $decrypted_value = openssl_decrypt($encrypted_value, $cipher, ENCRYPTION_KEY, 0, $iv);

        return $decrypted_value;
    }

}

/*End of file MYT_Controller.php*/
/*Location .application/Core/MYT_Controller.php*/