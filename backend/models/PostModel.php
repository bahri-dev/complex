<?php

namespace Models;

if ( ! defined('CORRECT_PATH')) exit();


use Library\Model as Model;


/**
 *      Post Model Class
 */
class PostModel extends Model {

    protected static $table = "posts";

    protected   $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => null),
        array('name' => 'slug', 'type' => 'varchar', 'default' => null),
        array('name' => 'title', 'type' => 'varchar', 'default' => null),
        array('name' => 'content', 'type' => 'text', 'default' => null),
        array('name' => 'file_path', 'type' => 'varchar', 'default' => null),
        array('name' => 'user_id', 'type' => 'int', 'default' => null, 'model' => 'Models\\UserModel', 'foreign' => 'id', 'virtual' => 'user'),
        array('name' => 'post_category_id', 'type' => 'int', 'default' => null, 'model' => 'Models\\PostCategoryModel', 'foreign' => 'id', 'virtual' => 'post_category'),
        array('name' => 'created_at', 'type' => 'datetime', 'default' => 'CURRENT_TIMESTAMP'),
    );

    /**
     * before Now date
     * @return string
     */
    public function getBeforeDate()
    {
        return dateBeforeNow($this->getAttribute('created_at'));
    }

    /**
     * short content text
     * @return string
     */
    public function getShortContent()
    {
        $str = strip_tags($this->getAttribute('content'));
        if (strlen($str) > 100) return substr($str, 0, 100) . "...";
        else return $str;
    }

}