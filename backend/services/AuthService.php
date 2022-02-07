<?php

    namespace Services;

    if ( ! defined('CORRECT_PATH')) exit();

/**********************************************************************************************
 *
 *      Auth Service
 *
 *      authorization
 *
**********************************************************************************************/


use Services\JWTService;
use Models\UserModel;


/*
 *      Auth Service Trait
 */
trait AuthService {

    /**
     *      generate API Token from user
     *      @param  UserModel   $user
     *      @return bool
     */
    public function generateAPITokenFromUser($user)
    {
        $api_token = JWTService::generateJWT(array(
            'id' => $user->getAttribute('id'),
            'email' => $user->getAttribute('email'),
            'token' => $user->getAttribute('token'),
        ));
        if (method_exists($this, '_getSession')) $this->_getSession()->authorized = $api_token;
        return $api_token;
    }

    /**
     *      get user from JWT
     *      @param  string      $jwt
     *      @return array|null
     */
    public function getUserFromJwt($jwt)
    {
        if (isset($jwt) && $jwt) {
            $json = JWTService::validateJWT($jwt);

            if ($json) {

                if (array_key_exists('id', $json) 
                    && array_key_exists('email', $json) 
                    && array_key_exists('token', $json)
                    && (array_key_exists('exp_verify', $json) && $json['exp_verify'])) {
                        $user = UserModel::find($json['id']);
                        
                        // check user email & token
                        if ($user->isExist()) {
                            if ($user->getAttribute('email') == $json['email']
                                && $user->getAttribute('token') == $json['token']) {
                                    // success
                                    if (method_exists($this, '_getRequest')) {
                                        $this->_getRequest()->addParameter('_user', $user);
                                    }
                                    if (method_exists($this, '_getView')) {
                                        $this->_getView()->setData('_user', $user);
                                    }

                                    return $user;
                            }
                        }
                }
            }
        }

        return NULL;
    }

    /**
     *      get user from session or header
     *      @return array|null
     */
    public function getUserFromSessionOrHeader()
    {
        $jwt = NULL;
        
        if (method_exists($this, '_getSession') && $this->_getSession()->authorized) {
            // check session
            $jwt = $this->_getSession()->authorized;
        }
        else if (method_exists($this, '_getRequest') && $this->_getRequest()->getHeader('Authorization')) {
            // check header
            $jwt = $this->_getRequest()->getHeader('Authorization');
            // bearer token
            if (preg_match('/Bearer\s(\S+)/', $jwt, $matches)) {
                $jwt = $matches[1];
            }
        }

        return $this->getUserFromJwt($jwt);
    }

}