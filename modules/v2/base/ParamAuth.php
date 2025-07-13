<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v2\base;

/**
 * Description of HttpHeaderAuth|QueryParamAuth
 *
 * @author spider
 */
class ParamAuth extends \yii\filters\auth\HttpHeaderAuth{
//class ParamAuth extends \yii\filters\auth\QueryParamAuth{
    
    /**
     * @var string the parameter name for passing the access token
     */
   //public $tokenParam = 'token';
  //public $header = 'X-Api-Key';
}

