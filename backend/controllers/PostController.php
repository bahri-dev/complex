<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use Library\RestController;
use Models\PostModel;
use Models\PostCategoryModel;
use Services\AuthService;


/**
 *      Post Controller Class
 */
class PostController extends RestController {

    use AuthService;

    public function __construct()
    {
        parent::__construct();
        $this->getUserFromSessionOrHeader();
    }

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
        $prev_post = NULL;
        $next_post = NULL;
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
            if ($post && $post->getAttribute('id')) {
                $prev_post = PostModel::where("`post_category_id` = 1")
                    ->andWhere("`id` < '".$post->getAttribute('id')."'")
                    ->orderBy("id", false)->limit(1)->get();
                $next_post = PostModel::where("`post_category_id` = 1")
                    ->andWhere("`id` > '".$post->getAttribute('id')."'")
                    ->orderBy("id")->limit(1)->get();
            }
        }
        if ($post && $post->getAttribute('title')) $title = $post->getAttribute('title');
        $this->_setJSON(false);
        $this->_getView()
            ->setData('post', $post)
            ->setData('posts', $posts)
            ->setData('title', $title)
            ->setData('prev_post', $prev_post)
            ->setData('next_post', $next_post)
            ->addJs('pages/post.js', 'js')
            ->setPage('post/audio');
    }

    /**
     * GET /post
     */
    public function index()
    {
        $this->_setJSON(false);

        $per_page = 10;
        $current_page = $this->_getRequest()->getParameter('page');
        if ($current_page > 0) $offset = ($current_page - 1) * $per_page;
        else {
            $offset = 0;
            $current_page = 1;
        }

        $data = PostModel::where("1")->orderBy("id", false)->limit($offset, $per_page)->getAll();
        $total_page = floor((PostModel::where("1")->count() - 1) / $per_page) + 1;

        $half_pages = 2;
        $start_page = $current_page - $half_pages;
        $end_page = $current_page + $half_pages;
        if ($start_page < 1) {
            $start_page = 1;
            $end_page = min($total_page, $start_page + 2 * $half_pages);
        }
        if ($end_page > $total_page) {
            $end_page = $total_page;
            $start_page = max(1, $end_page - 2 * $half_pages);
        }
        
        $this->_getView()
            ->setData('data', $data)
            ->setData('pagination', [
                'start' => $start_page,
                'end' => $end_page,
                'current' => $current_page,
                'total' => $total_page,
                'base_url' => $this->_getView()->getData('WEB_PATH') . "post?page=",
            ])
            ->setPage('post/index');
    }

    /**
     * GET /post/{id}
     */
    public function show($id)
    {
        $slug = $id;
        $post = PostModel::where("`slug` like '".$slug."'")->get();
        $this->_setJSON(false);
        $this->_getView()
            ->setData('data', $post)
            ->setPage('post/show');
    }

    /**
     * GET /post/new
     */
    public function new()
    {
        $this->_setJSON(false);
        parent::index();
        $categories = PostCategoryModel::all();
        $this->_getView()
            ->addJs('ckeditor5-build-classic/ckeditor.js', 'assets')
            ->addJs('pages/post.js', 'js')
            ->setData('categories', $categories)
            ->setPage('post/new');
    }

    /**
     * POST /post
     */
    public function insert()
    {
        $this->_getRequest()->addParameter('slug', substr(md5(time()), 0, 10));
        $this->_getRequest()->addParameter('user_id', $this->_getRequest()->getParameter('_user')->getAttribute('id'));
        if ($this->_getRequest()->getParameter('filename')) $this->_getRequest()->addParameter('file_path', "/public/contents/" . $this->_getRequest()->getParameter('filename'));
        parent::insert();
        $this->_getResponse()->redirect('/post');
    }

}