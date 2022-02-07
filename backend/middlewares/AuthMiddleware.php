<?php

    namespace Middlewares;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Auth Middleware
 *
 *      authentication middleware
 *
**********************************************************************************************/


use Library\Middleware as Middleware;
use Services\AuthService;
use Models\UserModel;


/*
 *      Auth Middleware Class
 */
class AuthMiddleware extends Middleware {

    use AuthService;

    /**
     *      handler
     *      @return bool
     */
    public function handle()
    {
        return $this->isLogin();
    }

    /**
     *      error handler
     *      @return void
     */
    public function errorHandler()
    {
        $this->_getResponse()->setStatusCode(401);
    }

    /**
     *      middleware to check login
     *      @return bool
     */
    public function isLogin()
    {
        return ($this->getUserFromSessionOrHeader() ? true : false);
    }

    /**
     *      get user from session
     *      @return array|null
     */
    public function getUserFromSessionOrHeader()
    {
        if ($this->_getSession()->authorized) {
            // check session
            $jwt = $this->_getSession()->authorized;
        }
        else if ($this->_getRequest()->getHeader('Authorization')) {
            // check header
            $jwt = $this->_getRequest()->getHeader('Authorization');
            // bearer token
            if (preg_match('/Bearer\s(\S+)/', $jwt, $matches)) {
                $jwt = $matches[1];
            }
        }

        return $this->getUserFromJwt($jwt);
    }

}