<?php

namespace Controllers;

if ( ! defined('CORRECT_PATH')) exit();


use Library\Controller;
use Services\AuthService;


/**
 *      Base Controller Class
 */
class BaseController extends Controller {

    use AuthService;

    public function __construct()
    {
        parent::__construct();
        // get user info
        $this->getUserFromSessionOrHeader();
        // get URI
        // $this->_getView()->setData('_uri', $this->_getRequest()->getURI());
    }

    /**
     * get pagination
     * @param   Model   $modelWithQuery
     * @param   int     $totalCount
     * @param   int     $current_page
     */
    public static function getPagination($modelWithQuery, $totalCount, $current_page)
    {
        $per_page = 10;
        if ($current_page > 0) $offset = ($current_page - 1) * $per_page;
        else {
            $offset = 0;
            $current_page = 1;
        }

        $data = $modelWithQuery->limit($offset, $per_page)->getAll();
        $total_page = floor(($totalCount - 1) / $per_page) + 1;

        $half_pages = 2;
        $start_page = $current_page - $half_pages;
        $end_page = $current_page + $half_pages;
        if ($start_page < 1) {
            $start_page = 1;
            $end_page = min($total_page, $start_page + 2 * $half_pages);
        }
        if ($end_page > $total_page) {
            $end_page = $total_page;
            $start_page = max(1, $end_page - 2 * $half_pages);
        }
        
        return [
            'data' => $data,
            'pagination' => [
                'start' => $start_page,
                'end' => $end_page,
                'current' => $current_page,
                'total' => $total_page,
            ]
        ];
    }

}