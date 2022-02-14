<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use Library\Controller;
use Services\AuthService;


/**
 *      Base Controller Class
 */
class BaseController extends Controller {

    use AuthService;

    public function __construct()
    {
        parent::__construct();
        // get user info
        $this->getUserFromSessionOrHeader();
        // get URI
        // $this->_getView()->setData('_uri', $this->_getRequest()->getURI());
    }

}