<?php

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      router
 *
 *      define Router class object
 *      routing...
 *
**********************************************************************************************/


use Library\Route as Route;


$router = Route::getInstance();


$router->get('', 'Home@index');
$router->post('/post_homE', 'Home@testIndex', 'User@login');
$router->get('/test/par/{id}/{type}', 'Home@test', 'User@login');
$router->rest('post', 'Post');