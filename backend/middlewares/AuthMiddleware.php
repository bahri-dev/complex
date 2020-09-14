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


/*
 *      Auth Middleware Class
 */
class AuthMiddleware extends Middleware {

    public function __construct()
    {
    }

    /**
     *      handler
     *      @return bool
     */
    public function handle()
    {
        return false;
    }

    /**
     *      error handler
     *      @return void
     */
    public function errorHandler()
    {
        $this->_getResponse()->setStatusCode(401);
    }

}