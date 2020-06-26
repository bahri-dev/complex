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
            $this->_getResponse()->redirect('/signup?error=ERR1001');
        }
        else if ($password != $rePassword) {
            $this->_getResponse()->redirect('/signup?error=ERR1002');
        }
        else if (!validatePassword($password)) {
            $this->_getResponse()->redirect('/signup?error=ERR1003');
        }
        else {
            // create new user
            $user = UserModel::create(array(
                'email' => $email,
                'name' => "",
                'password' => $password,
            ));
            if (!$user->save()) {
                $this->_getResponse()->redirect('/signup?error=ERR1004');
            }
            else {
                // success register
                $this->_getResponse()->redirect('/');
            }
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