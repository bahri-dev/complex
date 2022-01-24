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

    public static   $logs = array(),                // array of log data
                    $flagEnable = false,            // enable to add log or not
                    $flagVisible = false,           // response | view visible or not
                    $flagWritable = false;          // write log file or not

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
        if (static::$flagEnable && !is_null($log)) {
            if (is_array($log) && !empty($log)){
                static::$logs[] = json_encode($log);
            }
            else if ($log != "") {
                static::$logs[] = $log;
            }
        }
    }

    /**
     *      set enable to add log
     *      @return void
     */
    public static function setEnable()
    {
        static::$flagEnable = true;
    }

    /**
     *      set visible to show log
     *      @return void
     */
    public static function setVisible()
    {
        static::$flagVisible = true;
        static::setEnable();
    }

    /**
     *      set writable to save log file
     *      @return void
     */
    public static function setWritable()
    {
        static::$flagWritable = true;
        static::setEnable();
    }

    /**
     *      get log
     *      @param  boolean $isVisible
     *      @return string|null
     */
    public static function getLog($isVisible=false)
    {
        $isVisible = $isVisible || static::$flagVisible;
        $nowTime = date("H:i:s");
        if ($isVisible) {
            $result = "";
            foreach (static::$logs as $index => $log) {
                if (is_string($log)) $result .= " | [" . $nowTime . "] | LOG_" . $index . ": " . $log . PHP_EOL;
            }
        }
        else {
            $result = null;
        }
        return $result;
    }

    /**
     *      save logs to file
     *      @return void
     */
    public static function saveLogFile()
    {
        if (!static::$flagWritable) return;
        $nowDate = date("Y-m-d");
        $logFile = PATH_LOGS . $nowDate . ".log";
        $logs = static::getLog(true);
        $logHandler = fopen($logFile, "a+");
        if ($logHandler && $logs) {
            fwrite($logHandler, $logs);
            fclose($logHandler);
        }
    }

}