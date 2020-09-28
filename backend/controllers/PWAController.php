<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use \Config;
use Library\Controller;
use Library\Log;
use Services\PWAService;


/**
 *      PWA Controller Class
 */
class PWAController extends Controller {

    /**
     *      GET /
     */
    public function index()
    {
        $pwa = new PWAService();

        $this->_getView()
            ->setData('authorized', $this->_getSession()->authorized)
            ->setPage('home/index');
    }

}