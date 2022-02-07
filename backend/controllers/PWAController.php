<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use \Config;
use Controllers\BaseController as Controller;
use Library\Log;
use Services\PWAService;


/**
 *      PWA Controller Class
 */
class PWAController extends Controller {

    private $pwa;

    public function __construct()
    {
        $this->pwa = new PWAService();
    }

    /**
     *      GET /
     */
    public function index()
    {
        $this->_getView()
            ->setData('authorized', $this->_getSession()->authorized)
            ->addJs('/service-worker.js', '')
            ->setPage('home/index');
    }

    /**
     *      GET /service-worker.js
     */
    public function serviceWorker()
    {
        $js = file_get_contents(PATH_RES_JS . "service-worker.js");
        $this->_getResponse()
            ->setContentType('js')
            ->setContent($js);
    }

}