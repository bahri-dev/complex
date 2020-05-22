<?php

namespace Controllers;
use Library\Controller as Controller;


if ( ! defined('CORRECT_PATH')) exit();


/**
 *      User Controller Class
 */
class UserController extends Controller {

    public function login()
    {
        $this->_getView()
            ->addCss('bootstrap/css/bootstrap.min.css', 'assets')
            ->addCss('fontawesome-free-5.12.0/css/all.min.css', 'fonts')
            ->addCss('style.css', 'css')
            ->addJs('jquery/jquery-3.4.1.min.js', 'assets')
            ->addJs('popper/popper.min.js', 'assets')
            ->addJs('app.js', 'js')
            ->setLayout('basic')
            ->setPage('user/login');
    }

    public function signup()
    {
        $this->_getView()
            ->addCss('bootstrap/css/bootstrap.min.css', 'assets')
            ->addCss('fontawesome-free-5.12.0/css/all.min.css', 'fonts')
            ->addCss('style.css', 'css')
            ->addJs('jquery/jquery-3.4.1.min.js', 'assets')
            ->addJs('popper/popper.min.js', 'assets')
            ->addJs('app.js', 'js')
            ->setLayout('basic')
            ->setPage('user/signup');
    }

    public function signin()
    {
        $email = $this->_getRequest()->getParameter('email', 'POST');
        $password = $this->_getRequest()->getParameter('password', 'POST');
        // TODO
    }

    public function register()
    {
        // TODO
    }

    public function logout()
    {
        $this->_getResponse()
            ->redirect('/');
    }

}