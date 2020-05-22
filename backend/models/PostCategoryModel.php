<?php

namespace Models;
use Library\Model as Model;


if ( ! defined('CORRECT_PATH')) exit();


/**
 *      Post Category Model Class
 */
class PostCategoryModel extends Model {

    protected static $table = "post_category";

    protected   $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => null),
        array('name' => 'title', 'type' => 'varchar', 'default' => null),
    );

}