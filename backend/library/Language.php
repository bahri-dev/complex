<?php

    namespace Library;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Language Class
 *
 *      multiple languages
 *
**********************************************************************************************/


use Library\Log as Log;


/*
 *      Language Class
 */
class Language {

    protected   $layout,                            // layout file
                $page,                              // view page file
                $css,                               // css files
                $js,                                // js files
                $data,                              // data array
                $flagTheme = true;                  // data array

    private static $instance;                       // THE only instance of the class


    public function __construct()
    {
        $this->init();
    }

    /**
     *      get instance
     *      @return     View
     *      @example    View::getInstance()
     */
    public static function getInstance()
    {
        if ( !isset(self::$instance))
        {
            self::$instance = new self;
        }
       
        return self::$instance;
    }

    /**
     *      init | clear
     *      @param  string  $key
     *      @return View
     */
    public function init($key=null)
    {
        if (is_null($key)) {
            $this->layout = 'main';
            $this->page = null;
            $this->css = array();
            $this->js = array();
            $this->data = array();
        }
        else if ($key == 'layout') $this->layout = 'main';
        else if ($key == 'page') $this->page = null;
        else if ($key == 'css') $this->css = array();
        else if ($key == 'js') $this->js = array();
        else if ($key == 'data') $this->data = array();

        return $this;
    }
    
}