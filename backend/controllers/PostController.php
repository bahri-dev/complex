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
     * GET /post/audios
     */
    public function audios()
    {
        $posts = PostModel::where("`post_category_id` = 1")->getAll();
        $this->_setJSON(false);
        $this->_getView()
            ->setData('posts', $posts)
            ->setData('title', 'Audio')
            ->setPage('post/audios');
    }
    
    /**
     * GET /post/audio/{slug}
     * @param String $slug
     */
    public function audio($slug)
    {
        if ($slug == "play-all") {
            $posts = PostModel::where("`post_category_id` = 1")->getAll();
            $post = NULL;
        }
        else {
            $posts = NULL;
            $post = PostModel::where("`slug` like '".$slug."'")->get();
        }
        $this->_setJSON(false);
        $this->_getView()
            ->setData('post', $post)
            ->setData('posts', $posts)
            ->setPage('post/audio');
    }

}