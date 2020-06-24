<?php

namespace Controllers;
use Library\Controller as Controller;
use Library\Log as Log;


if ( ! defined('CORRECT_PATH')) exit();


/**
 *      User Controller Class
 */
class UserController extends Controller {

    /**
     *      middleware to check login
     */
    public function isLogin()
    {
        // TODO
        Log::addLog("session is " . $this->_getSession()->user);
        return true;
    }

    /**
     *      GET /login
     */
    public function login()
    {
        $this->_getView()
            ->addCss('bootstrap/css/bootstrap.min.css', 'assets')
            ->addCss('fontawesome-free-5.12.0/css/all.min.css', 'fonts')
            ->addCss('style.css', 'css')
            ->addJs('jquery/jquery-3.4.1.min.js', 'assets')
            ->addJs('popper/popper.min.js', 'assets')
            ->addJs('app.js', 'js')
            ->setData('body_class_name', 'login-body')
            ->setLayout('basic')
            ->setPage('user/login');
    }

    /**
     *      GET /signup
     */
    public function signup()
    {
        $this->_getView()
            ->addCss('bootstrap/css/bootstrap.min.css', 'assets')
            ->addCss('fontawesome-free-5.12.0/css/all.min.css', 'fonts')
            ->addCss('style.css', 'css')
            ->addJs('jquery/jquery-3.4.1.min.js', 'assets')
            ->addJs('popper/popper.min.js', 'assets')
            ->addJs('app.js', 'js')
            ->setData('body_class_name', 'login-body')
            ->setLayout('basic')
            ->setPage('user/signup');
    }

    /**
     *      POST /login
     */
    public function signin()
    {
        // TODO
        $email = $this->_getRequest()->getParameter('email', 'POST');
        $password = $this->_getRequest()->getParameter('password', 'POST');
        $remember = $this->_getRequest()->getParameter('check-remember', 'POST');
        Log::addLog("email is " . $email . ", password is " . $password . ", remember is " . $remember);
        // $this->_getResponse()->redirect('/');
    }

    /**
     *      POST /signup
     */
    public function register()
    {
        // TODO
        $email = $this->_getRequest()->getParameter('email', 'POST');
        $password = $this->_getRequest()->getParameter('password', 'POST');
        $rePassword = $this->_getRequest()->getParameter('re-password', 'POST');

        // validate
        if (!validateEmail($email)) {
            $errMsg = "Email should be correct.";
        }
        else if ($password != $rePassword) {
            $errMsg = "Password and Re-password should be same.";
        }
        else if (!validatePassword($password)) {
            $errMsg = "Password should be at least 8 characters in length and should include at least one upper case letter, one number, and one special character.";
        }
        else {
            $errMsg = "";
        }
        Log::addLog("validation error is " . $errMsg);
    }

    /**
     *      GET /logout
     */
    public function logout()
    {
        $this->_getResponse()
            ->redirect('/');
    }

}