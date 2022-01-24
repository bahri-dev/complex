<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use Library\RestController;


/**
 *      Post Controller Class
 */
class PostController extends RestController {

    /**
     *      GET /media/audio
     */
    public function audio()
    {
        $this->_getView()
            ->setLayout('basic')
            ->setData('title', 'Audio')
            ->setPage('post/audio');
    }

}