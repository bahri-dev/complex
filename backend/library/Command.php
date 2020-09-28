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
            $argv = null,                   // argv array
            $cmd = null,                    // command
            $options = null,                // options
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
        $this->argv = $this->request->getArgv();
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
                && in_array($this->argv[1], $this->enabledCommands)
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
            if (strlen($this->argv[$i]) == 2
                && substr($this->argv[$i], 0, 1) == "-") {
                $key = substr($this->argv[$i], 1, 1);
                $this->options[$key] = $this->argv[$i+1];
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
     *      [command] make migration
     *      @return void
     *      @example
     */
    private function makemigration()
    {
        // TODO
        echo "run make migration" . PHP_EOL;
        var_dump($this->options);
        $this->status = true;
    }

    /**
     *      [command] migrate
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
     *      [command] install
     *      @return void
     *      @example
     */
    private function install()
    {
        // TODO
    }

    /**
     *      [command] cron
     *      @return void
     *      @example
     */
    private function cron()
    {
        // TODO
    }

    /**
     *      [command] email
     *      @return void
     *      @example
     */
    private function email()
    {
        // TODO
    }

}