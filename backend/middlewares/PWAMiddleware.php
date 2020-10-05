<?php

    namespace Middlewares;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      PWA Middleware
 *
 *      check if request is PWA or not
 *
**********************************************************************************************/


use Library\Middleware as Middleware;


/*
 *      PWA Middleware Class
 */
class PWAMiddleware extends Middleware {

    /**
     *      check request and add new parameter to request
     *      @return bool
     */
    public function handle()
    {
        return false;
    }

}