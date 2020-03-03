<?php

    namespace Library;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Rest Controller Class
 *
 *      RESTful API - index(GET), show(GET), new(GET), edit(GET), insert(POST), update(POST,PUT), remove(POST,DELETE)
 *
**********************************************************************************************/


use Library\Log as Log;
use Library\Controller as Controller;


/*
 *      Rest Controller Class
 */
class RestController extends Controller {

    protected   $model,                         // Model instance
                $path;                          // view path


    public function __construct($model=null)
    {
        parent::__construct();

        $str = static::class;
        $this->path = str_ireplace("Controller", "", substr($str, strrpos($str, '\\') + 1));

        if (is_null($model)) $model = "Models\\" . $this->path . "Model";
        $this->_setModel($model);
    }

    /**
     *      set model
     *      @return void
     */
    protected function _setModel($model)
    {
        $this->model = $model;
    }

    /**
     *      set response
     *      @param  mixed   $data
     *      @param  string  $page
     *      @param  bool    $error
     *      @return void
     */
    protected function _setResponse($data, $page=null, $error=false)
    {
        if ($error) {
            // not content error
            $this->_getResponse()
                ->setStatusCode(404);
        }
        else {
            if ($this->flagJSON) {
                // json
                $this->_getResponse()
                    ->setContent($data);
            }
            else {
                // html
                $this->_getView()
                    ->setData('data', $data)
                    ->addCss('bootstrap/css/bootstrap.min.css', 'assets')
                    ->addCss('style.css', 'css')
                    ->addJs('jquery/jquery-3.4.1.min.js', 'assets')
                    ->addJs('popper/popper.min.js', 'assets')
                    ->addJs('app.js', 'js')
                    ->setPage($this->path . '/' . $page);
            }
        }
    }

    /**
     *      index
     *      show list
     *      @method GET     /model
     *      @return void
     */
    public function index()
    {
        $data = $this->model::where('1')->getAll();
        $this->_setJSON(true);

        $this->_setResponse($data, "index", empty($data));
    }

    /**
     *      show
     *      show item
     *      @method GET     /model/{id}
     *      @return void
     */
    public function show($id)
    {
        $data = $this->model::find($id);
        $this->_setJSON(true);

        $this->_setResponse($data, "show", !$data->isExist());
    }

    /**
     *      new
     *      show new created item
     *      @method GET     /model/new
     *      @return void
     */
    public function new()
    {
        $this->_setResponse(null, "new");
    }

    /**
     *      edit
     *      show edited item
     *      @method GET     /model/edit/{id}
     *      @return void
     */
    public function edit($id)
    {
        $data = $this->model::find($id);

        $this->_setResponse($data, "edit", !$data->isExist());
    }

    /**
     *      insert
     *      add new item
     *      @method POST    /model
     *      @return void
     */
    public function insert()
    {
        // TODO
        $this->_setJSON(true);
        // var_dump($this->_getRequest()->getParameter('keyone'));
    }

    /**
     *      update
     *      update item     /model/{id}
     *      @method PUT
     *      @return void
     */
    public function update($id)
    {
        // TODO
    }

    /**
     *      remove
     *      remove item
     *      @method DELETE  /model/{id}
     *      @return void
     */
    public function remove($id)
    {
        // TODO
    }
    
}