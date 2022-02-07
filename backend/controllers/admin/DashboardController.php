<?php

namespace Controllers\Admin;

if ( ! defined('CORRECT_PATH')) exit();


use \Config;
use Controllers\BaseController as Controller;
use Library\Log;


/**
 *      Admin Dashboard Controller Class
 */
class DashboardController extends Controller {

    /**
     *      GET /
     */
    public function index()
    {
        $this->_getView()
            ->setData('body_class_name', 'home-body')
            ->setData('flagTopImage', false)
            ->setData('authorized', $this->_getSession()->authorized)
            ->setPage('home/index');
    }

}