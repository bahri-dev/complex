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
        $title = "Complex - Audio";
        if ($slug == "play-all") {
            $posts = PostModel::where("`post_category_id` = 1")->getAll();
            $posts = json_encode(array_map(function($post) {
                return [
                    'title' => $post->getAttribute('title'),
                    'file_path' => $post->getAttribute('file_path'),
                ];
            }, $posts));
            $post = NULL;
            $title = "Play All Audio";
        }
        else {
            $posts = NULL;
            $post = PostModel::where("`slug` like '".$slug."'")->get();
        }
        if ($post && $post->getAttribute('title')) $title = $post->getAttribute('title');
        $this->_setJSON(false);
        $this->_getView()
            ->setData('post', $post)
            ->setData('posts', $posts)
            ->setData('title', $title)
            ->addJs('pages/post.js', 'js')
            ->setPage('post/audio');
    }

}