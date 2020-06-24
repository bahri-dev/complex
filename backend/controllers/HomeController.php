<?php

namespace Controllers;
use Library\Controller;
use Library\RestController;
use Library\Log;
use Models\UserModel;
use Models\PostModel;
use Models\PostCategoryModel;


if ( ! defined('CORRECT_PATH')) exit();


/**
 *      Home Controller Class
 */
class HomeController extends Controller {

    public function index()
    {
        // TODO
        Log::addLog("theme css" . $GLOBALS['CONFIG']->getConfig('THEME')['CSS'][0][0]);
        $this->_getView()
            ->addCss('bootstrap/css/bootstrap.min.css', 'assets')
            ->addCss('style.css', 'css')
            ->addJs('jquery/jquery-3.4.1.min.js', 'assets')
            ->addJs('popper/popper.min.js', 'assets')
            ->addJs('app.js', 'js')
            ->setPage('home/index');
    }

    // TODO
    // remove
    public function test($id, $type)
    {
        $post = PostModel::where("`id` >= 1")->andWhere("`id` < 10")->orderBy("title", false)->get();
        $user = UserModel::find(5);
        // $post->update('user', $user)->save();

        $this->_getResponse()
            ->setContent(['id' => $id, 'type' => $type]);
            // ->redirect('/post');

        $this->_getView()
            ->setData('title', 'Complex Test')
            ->setData('content', $post)
            ->addCss('bootstrap/css/bootstrap.min.css', 'assets')
            ->addCss('style.css', 'css')
            ->addJs('jquery/jquery-3.4.1.min.js', 'assets')
            ->addJs('popper/popper.min.js', 'assets')
            ->addJs('app.js', 'js')
            ->setPage('home');
        
        // $this->_setJSON(true);
    }

}