<?php

    namespace Services;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Build Service
 *
 *      build model, controller, middleware, service, migration
 *
**********************************************************************************************/


use \Config;
use Library\Service as Service;


/*
 *      Build Service Class
 */
class BuildService extends Service {

    private $modelPath,
            $modelBody,
            $controllerPath,
            $controllerBody,
            $middlewarePath,
            $middlewareBody,
            $servicePath,
            $serviceBody,
            $migrationPath,
            $migrationBody;


    public function __construct()
    {
        // model
        $this->modelPath = PATH_MODELS . "%s%sModel.php";
        $this->modelBody = "<?php

namespace Models%s;

if ( ! defined('CORRECT_PATH')) exit();


use Library\Model as Model;


/**
 *      %s Model Class
 */
class %sModel extends Model {

    protected static \$table = \"%s\";

    protected   \$schema = array(
        %s
        array('name' => 'id', 'type' => 'int', 'default' => null),
        array('name' => 'title', 'type' => 'varchar', 'default' => null),
        array('name' => 'content', 'type' => 'text', 'default' => null),
        array('name' => 'user_id', 'type' => 'int', 'default' => null, 'model' => 'Models\\UserModel', 'foreign' => 'id', 'virtual' => 'user'),
        array('name' => 'post_category_id', 'type' => 'int', 'default' => null, 'model' => 'Models\\PostCategoryModel', 'foreign' => 'id', 'virtual' => 'post_category'),
        array('name' => 'created_at', 'type' => 'datetime', 'default' => 'CURRENT_TIMESTAMP'),
    );

}";

        // controller
        $this->controllerPath = "";
        $this->controllerBody = "";

        // middleware
        $this->middlewarePath = "";
        $this->middlewareBody = "";

        // service
        $this->servicePath = "";
        $this->serviceBody = "";

        // migration
        $this->migrationPath = "";
        $this->migrationBody = "";
    }
    
    /**
     *      create new model in models
     *      @param  string  $model
     *      @param  string  $table
     *      @param  string  $field
     *      @param  string  &$message
     *      @return bool
     */
    public function makeModel($model, $table, $field, &$message)
    {
        $result = false;

        // model path & namespace & model class name
        $path = "";
        $namespace = "";
        $paths = explode(URI_SPLIT, $model);
        if (count($paths) > 1) {
            //
        }

        // table name

        // schema from field
        $schema = "";
        $fields = explode(",", $field);

        // file path and string body
        $filePath = sprintf($this->modelPath, $path, $model);
        $strBody = sprintf($this->modelBody, $namespace, $model, $model, $table, $schema);

        // write
        $handler = fopen($filePath, "w");
        if ($handler) {
            $result = fwrite($handler, $strBody);
            fclose($handler);
        }
        if ($result) {
            $message = "created new model: " . $filePath;
            return true;
        }
        else {
            $message = "You typed wrong command or some issues in it. Please try again!";
            return false;
        }
    }
    
    /**
     *      create new controller in controllers
     *      @return bool
     */
    public function makeController()
    {
        // TODO
        return false;
    }
    
    /**
     *      create new middleware in middlewares
     *      @return bool
     */
    public function makeMiddleware()
    {
        // TODO
        return false;
    }
    
    /**
     *      create new service in services
     *      @return bool
     */
    public function makeService()
    {
        // TODO
        return false;
    }
    
    /**
     *      create new migration in migrations
     *      @return bool
     */
    public function makeMigration()
    {
        // TODO
        return false;
    }

}