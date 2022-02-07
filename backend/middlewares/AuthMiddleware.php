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

}