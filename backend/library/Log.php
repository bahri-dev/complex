<?php

    namespace Library;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Log Handler
 *
 *      add & show all logs
 *
**********************************************************************************************/


/*
 *      Log Class
 */
class Log {

    public static $logs = array();

    public function __construct()
    {
    }

    /**
     *      add log
     *      @param  string|array  $log
     *      @return void
     */
    public static function addLog($log)
    {
        if (!is_null($log)) {
            if (is_array($log) && !empty($log)){
                static::$logs[] = json_encode($log);
            }
            else if ($log != "") {
                static::$logs[] = $log;
            }
        }
    }

    /**
     *      show log
     *      @return void
     */
    public static function showLog()
    {
        // TODO
        foreach (static::$logs as $index => $log) {
            echo " | LOG_" . $index . ": " . $log . PHP_EOL;
        }
    }

}