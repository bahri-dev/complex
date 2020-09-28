<?php

    namespace Library;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      commands
 *
 *      This contains all commands.
 *      command type : php complex {command} [options]
 *      command : makemigration, migrate, mysqldump, mysqlrestore, install, cron, etc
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

    private $request = null,                // Request instance
            $cmd = null,                    // command
            $options = array(),             // options
            $enabledCommands = array(
                'makemigration',            // make new migration
                'migrate',                  // migrate database
                'mysqldump',                // mysql dump
                'mysqlrestore',             // mysql restore
                'install',                  // install app
                'cron',                     // cron job
                'email',                    // send email
            ),                              // enabled commands
            $status = null;                 // status of result


    public function __construct()
    {
        $this->request = Request::getInstance();
        $this->status = false;
    }

    /**
     *      check command request is validated
     *      @return bool
     */
    private function isValidate()
    {
        return ($this->request->isCLI() 
            && count($this->request->getArgv()) > 1
            && $this->request->getArgv()[0] == "complex"
            && in_array($this->request->getArgv()[1], $this->enabledCommands));
    }

    /**
     *      run
	 * 		@return bool
     */
    public function run()
    {
        Log::addLog("command is " . implode(" ", $this->request->getArgv()));

        if (!$this->isValidate()) return;

        $this->cmd = $this->request->getArgv()[1];

        echo "run " . $this->cmd . PHP_EOL;

        return $this->status;
    }

}