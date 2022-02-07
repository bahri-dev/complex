<?php

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      common functions
 *
 *      There are most important and general functions of all controllers, services, etc
 *      This contains some functions like the following.
 *
**********************************************************************************************/

/**
 * date difference now
 * @param string $date
 * @return string
 */
function dateBeforeNow($date) {
    $now = time();
    $your_date = strtotime($date);
    $datediff = ceil(($now - $your_date)/86400);
    return ($datediff > 0 ? $datediff . " days ago" : "today");
}
