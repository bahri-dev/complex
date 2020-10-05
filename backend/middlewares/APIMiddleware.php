<?php

    namespace Middlewares;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      API Middleware
 *
 *      check if request is API or not
 *
**********************************************************************************************/


use Library\Middleware as Middleware;


/*
 *      API Middleware Class
 */
class APIMiddleware extends Middleware {

    /**
     *      check request and add new parameter to request
     *      @return bool
     */
    public function handle()
    {
        return false;
    }

}