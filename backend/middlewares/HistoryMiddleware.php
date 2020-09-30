<?php

    namespace Middlewares;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      History Middleware
 *
 *      visit customer logs history
 *
**********************************************************************************************/


use Library\Middleware as Middleware;


/*
 *      History Middleware Class
 */
class HistoryMiddleware extends Middleware {

    /**
     *      after handler
     *      save history of customer
     *      @return void
     */
    public function afterHandler()
    {
        // TODO
    }

}