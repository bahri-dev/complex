<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use Library\RestController;
use Controllers\BaseController;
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
     * GET /post/english
     */
    public function english()
    {
        $this->_setJSON(false);

        $current_page = $this->_getRequest()->getParameter('page');

        $page = BaseController::getPagination(
            PostModel::where("`post_category_id` = 3"), 
            PostModel::where("`post_category_id` = 3")->count(),
            $current_page
        );
        $data = $page['data'];
        $pagination = $page['pagination'];
        $pagination['base_url'] = $this->_getView()->getData('WEB_PATH') . "english?page=";
        
        $this->_getView()
            ->setData('data', $data)
            ->setData('title', 'English')
            ->setData('pagination', $pagination)
            ->setPage('post/index');
    }

    /**
     * GET /post/blogs
     */
    public function blogs()
    {
        $this->_setJSON(false);

        $blogs = PostModel::where("`post_category_id` = 4")->getAll();
        
        $this->_getView()
            ->setData('blogs', $blogs)
            ->setData('title', 'Blogs')
            ->setPage('post/blogs');
    }

    /**
     * GET /post
     */
    public function index()
    {
        $this->_setJSON(false);

        $current_page = $this->_getRequest()->getParameter('page');

        $page = BaseController::getPagination(
            PostModel::where("1")->orderBy("id", false), 
            PostModel::where("1")->count(),
            $current_page
        );
        $data = $page['data'];
        $pagination = $page['pagination'];
        $pagination['base_url'] = $this->_getView()->getData('WEB_PATH') . "post?page=";
        
        $this->_getView()
            ->setData('data', $data)
            ->setData('pagination', $pagination)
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
        // file upload
        $file_path = "/public/contents/" . $this->_getRequest()->getParameter('filename');
        $dist_path = PATH_PUBLIC . "contents/" . $this->_getRequest()->getParameter('filename');
        if (isset($_FILES['input-file']) && $_FILES['input-file']['error'] === UPLOAD_ERR_OK) {
            $upload_success = move_uploaded_file($_FILES["input-file"]["tmp_name"], $dist_path);
        }
        if ($this->_getRequest()->getParameter('filename')) $this->_getRequest()->addParameter('file_path', $file_path);
        parent::insert();
        $this->_getResponse()->redirect('/post');
    }

    /**
     * POST /api/v1/post/upload
     * @param   File   input-file
     */
    public function upload()
    {
        // file upload
        $dist_path = PATH_PUBLIC . "contents/" . $_FILES["input-file"]["name"];
        if (isset($_FILES['input-file']) && $_FILES['input-file']['error'] === UPLOAD_ERR_OK) {
            $upload_success = move_uploaded_file($_FILES["input-file"]["tmp_name"], $dist_path);
        }
        $this->_getResponse()
            ->setContent(['file-path' => $dist_path, 'success' => $upload_success]);
    }

}