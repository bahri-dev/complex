<?php

namespace Controllers;
use Library\Controller;
use Library\RestController;
use Library\Log;
use Models\UserModel;
use Models\PostModel;
use Models\PostCategoryModel;
use Controllers\UserController;


if ( ! defined('CORRECT_PATH')) exit();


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
        // Log::addLog("theme css" . $GLOBALS['CONFIG']->getConfig('THEME')['CSS'][0][0]);
        $this->_getView()
            // ->disableTheme()
            ->setData('body_class_name', 'home-body')
            ->setData('flagTopImage', true)
            ->setData('authorized', $this->_getSession()->authorized)
            ->setPage('home/index');
    }

    // TODO
    // remove
    public function test($id, $type)
    {
        $post = PostModel::where("`id` >= 1")->andWhere("`id` < 10")->orderBy("title", false)->get();
        $user = UserModel::find($id);
        // $post->update('user', $user)->save();

        $userController = new UserController();

        $this->_getResponse()
            ->setContent(['id' => $id, 'type' => $type]);
            // ->redirect('/post');

        $this->_getView()
            ->setData('title', 'Complex Test')
            ->setData('authorized', $userController->getUserFromSessionOrHeader()->getAttribute('token'))
            // ->setData('authorized', $user->getAttribute('token'))
            ->setPage('home/index');
        
        // $this->_setJSON(true);
    }

}