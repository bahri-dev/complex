<?php

namespace Controllers;
use Library\Controller as Controller;
use Library\Log as Log;
use Models\UserModel;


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
            // create new user
            $user = UserModel::create(array(
                'email' => $email,
                'name' => "",
                'password' => $password,
            ));
            if (!$user->save()) {
                $errMsg = "New user is failed to save.";
            }
            else {
                // success register
                $errMsg = "";
                $this->_getResponse()->redirect('/');
            }
        }

        if ($errMsg != "") {
            // error
            Log::addLog("validation error is " . $errMsg);
        }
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