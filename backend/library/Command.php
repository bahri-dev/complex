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
            $status;                        // status of result


    public function __construct()
    {
        $this->request = Request::getInstance();
        $this->argv = $this->request->argv;
        $this->status = false;
        $this->options = array(
            '-' => "",                      // main option
        );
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
                && method_exists($this, $this->argv[1]));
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

        Log::addLog("staus is " . ($this->status ? 'TRUE' : 'FALSE'));
        return $this->status;
    }

    /**
     *      [command] make new migration
     *      @return void
     *      @example -n <migration_name> -t <table_name> -c <command_type> -d <data>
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
        echo "run make migration" . PHP_EOL;
        var_dump($this->options);
        $this->status = true;
    }

    /**
     *      [command] migrate database
     *      @return void
     *      @example
     */
    private function migrate()
    {
        // TODO
    }

    /**
     *      [command] mysql dump
     *      @return void
     *      @example
     */
    private function mysqldump()
    {
        // TODO
    }

    /**
     *      [command] mysql restore
     *      @return void
     *      @example
     */
    private function mysqlrestore()
    {
        // TODO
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
        $email = new EmailService();
    }

}