<?php

namespace App\Controllers;

use App\Core\MYT_Controller;
use App\Models\Webapp_log;

class Trails extends MYT_Controller
{
    protected $webappLogModel;

    public function initController($request, $response, $logger)
    {
        $this->public_page = true;
        parent::initController($request, $response, $logger);
        $this->_load_essentials();
    }

    protected function _load_essentials()
    {
        $this->webappLogModel = new Webapp_log();
    }

    public function get()
    {
        if (($response = $this->_api_validation()) !== true) return $response;

        $controller = $this->payload['table_name'] ?? null;
        $search     = $this->payload['search']     ?? null;

        $trails = $this->webappLogModel->get_all($controller, $search);
        
        $response_status = empty($trails) ? FAIL_NOT_FOUND : SUCCESS;
        $response        = empty($trails) ? ['No trail records found.'] : ['data' => $trails];

        return $this->_create_response($response_status, $response);
    }
}