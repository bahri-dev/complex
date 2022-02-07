<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use \Config;
use Controllers\BaseController as Controller;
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
        $this->getUserFromJwt($this->_getSession()->authorized);
        // Log::addLog("theme css" . Config::getConfig('THEME')['CSS'][0][0]);
        $this->_getView()
            // ->disableTheme()
            ->setData('body_class_name', 'home-body')
            ->setData('flagTopImage', true)
            ->setData('authorized', $this->_getSession()->authorized)
            // ->setData('db', \Library\Database::getInstance()->selectArray("complex_users_table", "`id` > ?", [0]))
            // ->setData('db', \Library\Database::getInstance()->insertArray("complex_users_table", [
            //     'email' => 'testtest@email.com',
            //     'name' => 'testtesttest',
            // ]))
            // ->setData('db', \Library\Database::getInstance()->updateArray("complex_users_table", [
            //     'email' => 'updated_test@email.com',
            //     'password' => '$2y$10$bePwg4/F6h1rrjPE.5n6SehYuIFG2C7eNV/LsCij2bgscVfDd8FtW',
            // ], "`id` = ?", [9]))
            // ->setData('db', \Library\Database::getInstance()->deleteArray("complex_users_table", "`id` IN (?, ?)", [9, 10]))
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
            ->setData('authorized', $this->_getRequest()->getParameter('_user')->getAttribute('token'))
            ->setPage('home/index');
        
        // $this->_setJSON(true);
    }

}