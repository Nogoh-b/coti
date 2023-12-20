<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\components;
use Yii;
use yii\helpers\StringHelper;

class StringManager {
    //put your code here

    public static function moveExtensionFile($file_name){
    // J'explose dans un tableau à chaque fois que je rencontre un point
        $file_array = explode ('.',$file_name);
    // Je récupère l'indice dans le tableau de l'extension "jpg", soit le dernier élément
        $extension = count ($file_array) - 1;
    // Je découpe en enlevant l'extension cad (la taille de "jpg" + la taille du point d'où le -1)
        $New = substr ($file_name,0,strlen($file_name) -strlen ($file_array[$extension])-1);
    // J'affiche
        return $New;
    }
    /**
     * 
     * @param string $string
     * @return string
     */
    public static function lowercaseString($string) {
        return strtolower($string);
    }

    /**
     *
     * @param $string
     * @return string Mettre la première lettre de la chaine en Majuscule
     */
    public static function ucwordsString($string) {
        return ucwords($string);
    }
    /**
     * Capitalize string
     * @param string $string
     * @return string
     */
    public static  function uppercaseString($string) {
        return strtoupper($string);
    }
    public static  function ucfirst($string) {
        return ucfirst($string);
    }
    /**
     * Explode string 
     * @param string $delimite
     * @param string $string
     */
    public static function ExplodeString($delimite,$string) {
        return explode($delimite, $string);
    }

    /**
     * @version  v1.0.0
     * @return string un token est composé de plusieurs timestamp
     */
    public static function setToken(){
       // return md5(uniqid()).DateManager::getTimestamp();
        return DateManager::getTimestamp();
    }
    public function randomTokenInteger($length){
        $number= "0123456789";
        return substr(str_shuffle(str_repeat($number, $length)), 0, $length);
    }
    
    /**
     * Validates secretCode
     *
     * @param string $secretCode secretCode to validate
     * @return bool if secretCode provided is valid for current user
     */
    public static function validateSecretCode($secretCode,$secretCodeHash)
    {
        return Yii::$app->getSecurity()->validatePassword($secretCode, $secretCodeHash);
    }
    
    /**
     * Generates secretCode hash from secretCode and sets it to the model
     *
     * @param string $secretCode
     */
    public static function getSecretCodeHash($secretCode)
    {
        return Yii::$app->getSecurity()->generatePasswordHash($secretCode);
    }

    public static function generateNumberRand($length)
    {
        $tab_match = [];
        while(count($tab_match) < $length)
        {
            preg_match_all ('#\d#', hash("sha512",openssl_random_pseudo_bytes("128", $cstrong)), $matches);
            $tab_match = array_merge($tab_match,$matches[0]);
        }
        shuffle($tab_match);
        return implode('',array_slice($tab_match,0,$length));	
    }
}
