<?php

    namespace Services;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Build Service
 *
 *      build model, controller, middleware, service, migration
 *
**********************************************************************************************/


use Library\Service as Service;


/*
 *      Build Service Class
 */
class BuildService extends Service {
    
    /**
     *      create new model in models
     *      @return bool
     */
    public function makeModel()
    {
        // TODO
        return false;
    }
    
    /**
     *      create new controller in controllers
     *      @return bool
     */
    public function makeController()
    {
        // TODO
        return false;
    }
    
    /**
     *      create new middleware in middlewares
     *      @return bool
     */
    public function makeMiddleware()
    {
        // TODO
        return false;
    }
    
    /**
     *      create new service in services
     *      @return bool
     */
    public function makeService()
    {
        // TODO
        return false;
    }
    
    /**
     *      create new migration in migrations
     *      @return bool
     */
    public function makeMigration()
    {
        // TODO
        return false;
    }

}