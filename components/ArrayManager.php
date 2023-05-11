<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\components;
use app\modules\v1\modules\posts\models\Post;
use yii;
use yii\helpers\ArrayHelper;
use yii\helpers\StringHelper;

   /**
     *
     * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
     * @version V1.0.0
     * @copyright (c) 2019, mendolearn
     */
class ArrayManager {
    //put your code here

    const ACTIVE_OK=10;
    const ACTIVE_NO=0;
    /**
     * Titre : Mélange les éléments d'un tableau de manière aléatoire
     *
     * @param $array Origin array à mélanger
     * @return array New array
     * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
     * @version V1.0.0
     * @copyright (c) 2019, mendolearn
     */
    public static function randomArray ($array) {
        // verifie si c'est un tableau
        if (!is_array($array)) {
            return array();
        }
        // set le random
        srand((float) microtime() * 10000000);
        // mélange les clés du tableau
        $keys = array_rand($array, count($array));
        // set un nouveau tableau pour stoker le nouveau résultat
        $result = array();
        // rempli le tableau, avec les clés mélangés
        foreach ($keys as $v) {
            $result[$v] = $array[$v];
        }
        // renvoi le résultat, le tableau, dans la fonction
        return $result;
    }

    /**
     * @param $array
     * @param $attribute
     * @return array trie le tableau par ordre décroissant de l'attribut en paramètre
     */
    public static function arrayMultiSort($array, $attribute){
        if(empty($array)){
            return [];
        }
        foreach($array as $cle=>$value) {
            $data[$cle] = $value->$attribute;
        }
        array_multisort($data, SORT_DESC, $array);
        return $array;
    }

    /**
     * @param array $array
     * @param array $attributes
     * @param array $sort
     * $data = [
                ['age' => 30, 'name' => 'Alexander'],
                ['age' => 30, 'name' => 'Brian'],
                ['age' => 19, 'name' => 'Barney'],
    ];
    ArrayHelper::multisort($data, ['age', 'name'], [SORT_ASC, SORT_DESC]);
     */
    public  static  function sortArrayInArray(array $array,array $attributes, array $sort){

        ArrayHelper::multisort($array,$attributes, $sort);
        return $array;
    }
    public static function insertDataToHeadArray(array $array, $data){
        // décalage circulaire à un pas vers la gauche

    }

    /**
     *  Return a array with unique data
     * @param array $array
     * @return array
     */
    public static function uniqueData($array=[]){
        $data = [];
        foreach ($array as $row){
            if(!in_array($row,$data)){
                $data [] = $row;
            }
        }
        return $data;
    }
}
