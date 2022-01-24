<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use Library\RestController;
use Models\PostModel;


/**
 *      Post Controller Class
 */
class PostController extends RestController {

    /**
     *      GET /post/audio
     */
    public function audio()
    {
        $posts = PostModel::where('1')->getAll();
        $this->_setJSON(false);
        $this->_getView()
            ->setData('posts', $posts)
            ->setLayout('basic')
            ->setData('title', 'Audio')
            ->setPage('post/audio');
    }

}