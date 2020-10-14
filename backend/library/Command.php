<?php

    namespace Library;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      commands
 *
 *      This contains all commands.
 *      command type : php complex {command} [options]
 *      command : makemigration, migrate, mysqldump, mysqlrestore, cron, email, etc
 *      options : -u, -f, etc
 *
**********************************************************************************************/


use \Config;
use Library\Log as Log;
use Library\Request as Request;
use Library\Database as Database;
use Services\CronService;
use Services\EmailService;
use Services\BuildService;


/*
 *      Command Class
 */
class Command {

    private $request,                       // Request instance
            $argv,                          // argv array
            $cmd,                           // command
            $options,                       // options
            $status,                        // status of result
            $message;                       // message of result


    public function __construct()
    {
        $this->request = Request::getInstance();
        $this->argv = $this->request->argv;
        $this->status = false;
        $this->options = array(
            '-' => "",                      // main option
        );
        $this->message = "";
    }

    /**
     *      check command request is validated
     *      @return bool
     */
    private function isValidate()
    {
        return ($this->request->isCLI() 
                && count($this->argv) > 1
                && $this->argv[0] == "complex"
                && method_exists($this, $this->argv[1])
                && !in_array($this->argv[1], ["__construct", "isValidate", "run", "_showMessage", "_getOption"]));
    }

    /**
     *      show message in prompt
     *      @return void
     */
    private function _showMessage()
    {
        Log::addLog("staus is " . ($this->status ? 'TRUE' : 'FALSE'));
        echo "[" . date("Y-m-d H:i:s") . "] " . ($this->status ? 'Success! ' : 'Failed! ') 
            . $this->cmd . PHP_EOL . $this->message . PHP_EOL;
    }

    /**
     *      get option
     *      @param  string  $key
     *      @param  bool    $isMain
     *      @return string
     */
    private function _getOption($key, $isMain=false)
    {
        if($isMain && $this->_getOption($key) == "") return $this->_getOption('-');
        return isset($this->options[$key]) ? $this->options[$key] : "";
    }

    /**
     *      run
	 * 		@return bool
     */
    public function run()
    {
        Log::addLog("command is " . implode(" ", $this->argv));

        // check validate
        if (!$this->isValidate()) {
            Log::addLog("command is invalid.");
            return $this->status;
        }

        // get cmd and options
        $this->cmd = $this->argv[1];
        for($i = 2; $i < count($this->argv); ) {
            // option key - value
            if (strlen($this->argv[$i]) == 2 && preg_match("/\-[a-zA-Z]/i", $this->argv[$i])) {
                $key = substr($this->argv[$i], 1, 1);
                $this->options[$key] = ($i < (count($this->argv) - 1)) ? $this->argv[$i+1] : "";
                $i += 2;
                continue;
            }
            // main option
            if ($this->options['-'] == "") {
                $this->options['-'] = $this->argv[$i];
            }
            $i ++;
        }

        // call cmd method
        $this->{$this->cmd}();
        $this->_showMessage();
        
        return $this->status;
    }

    /**
     *      [command] make new model
     *      @return void
     *      @example [-m] <model_name> -t <table_name> -f <fields>
     *      @example makemodel Sample -t sample -f id,title,desc
     */
    private function makemodel()
    {
        // TODO
        $builder = new BuildService();
        $this->status = $builder->makeModel(
            $this->_getOption('m', true),       // model
            $this->_getOption('t'),             // table
            $this->_getOption('f'),             // field
            $this->message);
    }

    /**
     *      [command] make new controller
     *      @return void
     *      @example [-c] <controller_name> -p <parent_controller>
     */
    private function makecontroller()
    {
        // TODO
        $builder = new BuildService();
        $this->status = $builder->makeMigration();
    }

    /**
     *      [command] make new middleware
     *      @return void
     *      @example [-m] <middleware_name>
     */
    private function makemiddleware()
    {
        // TODO
        $builder = new BuildService();
        $this->status = $builder->makeMigration();
        
    }

    /**
     *      [command] make new service
     *      @return void
     *      @example [-s] <service_name>
     */
    private function makeservice()
    {
        // TODO
        $builder = new BuildService();
        $this->status = $builder->makeMigration();
        
    }

    /**
     *      [command] make new migration
     *      @return void
     *      @example [-m] <migration_name> -t <table_name> -c <command_type> -d <data>
     */
    private function makemigration()
    {
        // TODO
        // make *.sql files in resource/database/migrations
        // it depends on up | down
        // ALTER TABLE `users` ADD COLUMN `createdate_old` VARCHAR(8) NULL AFTER `createdate`;
        // ALTER TABLE `users` DROP COLUMN `createdate`;
        // ALTER TABLE `users` CHANGE COLUMN `createdate_old` `createdate` VARCHAR(8) NOT NULL ;
        // update users set createdate_old = DATE_FORMAT(createdate,'%Y%m%d');
        $builder = new BuildService();
        // var_dump($this->options);
        $this->status = $builder->makeMigration();
        
    }

    /**
     *      [command] migrate database
     *      @return void
     *      @example [-m] <migration_name> -d <up_down>
     */
    private function migrate()
    {
        // TODO
        $db = Database::getInstance();
    }

    /**
     *      [command] mysql dump
     *      @return void
     *      @example
     */
    private function mysqldump()
    {
        // TODO
        $db = Database::getInstance();
    }

    /**
     *      [command] mysql restore
     *      @return void
     *      @example
     */
    private function mysqlrestore()
    {
        // TODO
        $db = Database::getInstance();
    }

    /**
     *      [command] cron job
     *      @return void
     *      @example
     */
    private function cron()
    {
        // TODO
        $cron = new CronService();
    }

    /**
     *      [command] send email
     *      @return void
     *      @example
     */
    private function email()
    {
        // TODO
        $emailer = new EmailService();
    }

    /**
     *      [command] show version
     *      @return void
     *      @example
     */
    private function version()
    {
        // TODO
        // show version of config
    }

    /**
     *      [command] help
     *      @return void
     *      @example
     */
    private function help()
    {
        // TODO
        // show all commands to help
    }

}