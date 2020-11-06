<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use \Config;
use Library\Controller;
use Library\RestController;
use Library\Log;
use Models\UserModel;
use Models\PostModel;
use Models\PostCategoryModel;


/**
 *      Home Controller Class
 */
class HomeController extends Controller {

    /**
     *      GET /
     */
    public function index()
    {
        // TODO
        // Log::addLog("theme css" . Config::getConfig('THEME')['CSS'][0][0]);
        $this->_getView()
            // ->disableTheme()
            ->setData('body_class_name', 'home-body')
            ->setData('flagTopImage', true)
            ->setData('authorized', $this->_getSession()->authorized)
            ->setData('db', \Library\Database::getInstance()->selectArray("complex_users_table", "`id` > ?", [0]))
            ->setPage('home/index');
    }

    // TODO
    // remove
    public function test($id, $type)
    {
        $post = PostModel::where("`id` >= 1")->andWhere("`id` < 10")->orderBy("title", false)->get();
        $user = UserModel::find($id);
        // $post->update('user', $user)->save();

        $this->_getResponse()
            ->setContent(['id' => $id, 'type' => $type]);
            // ->redirect('/post');

        $this->_getView()
            ->setData('title', 'Complex Test')
            ->setData('authorized', $this->_getRequest()->getParameter('user')->getAttribute('token'))
            ->setPage('home/index');
        
        // $this->_setJSON(true);
    }

}