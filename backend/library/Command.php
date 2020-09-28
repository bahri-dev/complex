<?php

    namespace Library;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      commands
 *
 *      This contains all commands.
 *      command type : php complex {command} [options]
 *      command : makemigrations, migrate, mysqldump, mysqlrestore, install, cron, etc
 *      options : -u, -f, etc
 *
**********************************************************************************************/


use \Config;
use Library\Log as Log;
use Library\Request as Request;


/*
 *      Command Class
 */
class Command {

    protected   $request = null;                // Request instance


    public function __construct()
    {
        $this->request = Request::getInstance();
    }

    /**
     *      run
	 * 		@return void
     */
    public function run()
    {
        var_dump($this->request->getArgv());
    }

}