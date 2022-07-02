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


Route::get('', 'Home@index');
Route::get('/login', 'User@login');
Route::get('/signup', 'User@signup');
Route::get('/logout', 'User@logout');
Route::get('/forgot-password', 'User@forgotPassword');
Route::post('/login', 'User@signin');
Route::post('/signup', 'User@register');
Route::get('/test/{id}/{type}', 'Home@test')->middleware('Auth');
Route::get('/post/english', 'Post@english')->middleware('Auth');
Route::get('/post/audios', 'Post@audios')->middleware('Auth');
Route::get('/post/audio/{slug}', 'Post@audio')->middleware('Auth');
Route::get('/post/blogs', 'Post@blogs')->middleware('Auth');
Route::rest('/post', 'Post')->middleware('Auth');

Route::get('/admin', 'Admin\Dashboard@index');

// TODO
// API router
Route::get('/api/v1/post', 'Post@index')->middleware(['Auth', 'API']);
Route::post('/api/v1/post/upload', 'Post@upload');

// TODO
// Web App router
Route::get('/app', 'PWA@index')->middleware('PWA');
Route::get('/service-worker.js', 'PWA@serviceWorker')->middleware('PWA');