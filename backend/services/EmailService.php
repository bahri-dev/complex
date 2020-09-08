<?php

    namespace Services;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Email Service
 *
 *      use php mailer
 *
**********************************************************************************************/


use Library\Service as Service;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


/*
 *      Email Service Class
 */
class EmailService extends Service {

    protected $mailer;

    public function __construct()
    {
        $this->mailer = new PHPMailer(TRUE);
    }

}