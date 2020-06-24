<?php

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      common functions
 *
 *      This contains some functions like the following.
 *      encrypt functions - id=>encrypt_id, api_key=>encrypt_api_key, etc
 *      token generator function
 *
**********************************************************************************************/


/**
 *      generate random string
 *      @param  int     $len
 *      @return string
 */
function generateRandomString($len)
{
    $result = "";

    return $result;
}

/**
 *      validate name
 *      @param  string  $str
 *      @return bool
 */
function validateName($str)
{
    return (preg_match("/^[a-zA-Z ]*$/", $str));
}

/**
 *      validate email
 *      @param  string  $email
 *      @return bool
 */
function validateEmail($email)
{
    return (filter_var($email, FILTER_VALIDATE_EMAIL));
}

/**
 *      validate URL
 *      @param  string  $website
 *      @return bool
 */
function validateUrl($website)
{
    return (preg_match("/\b(?:(?:https?|ftp):\/\/|www\.)[-a-z0-9+&@#\/%?=~_|!:,.;]*[-a-z0-9+&@#\/%=~_|]/i", $website));
}

/**
 *      validate password
 *      @param  string  $password
 *      @return bool
 */
function validatePassword($password)
{
    // Validate password strength
    $uppercase = preg_match('@[A-Z]@', $password);
    $lowercase = preg_match('@[a-z]@', $password);
    $number    = preg_match('@[0-9]@', $password);
    $specialChars = preg_match('@[^\w]@', $password);
    return ($uppercase && $lowercase && $number && $specialChars && strlen($password) >= 8);
}
