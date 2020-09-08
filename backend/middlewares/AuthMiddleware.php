<?php

    namespace Services;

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

}