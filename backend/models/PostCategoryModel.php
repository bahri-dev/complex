<?php

namespace Models;

if ( ! defined('CORRECT_PATH')) exit();


use Library\Model as Model;


/**
 *      Post Category Model Class
 */
class PostCategoryModel extends Model {

    protected static $table = "post_categories";

    protected   $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => null),
        array('name' => 'title', 'type' => 'varchar', 'default' => null),
    );

}