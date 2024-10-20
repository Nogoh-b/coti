<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\components;

use Faker\Provider\DateTime;
/**
 * Make all methods for others actions  only for the date 
 *
 * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
 * @version V1.0.0
*/

class DateManager {
    //put your code here
    public static function dateNowDateTime($format ="") {
        return ($format == "") ? date("Y-m-d H:i:s") : date($format);
    }
    public static function diffDayBetweenDate($dateStart, $dateEnd){
        // Date de début et de fin dynamiques, par exemple venant d'un formulaire ou d'une base de données
        $dateDebut = new DateTime($dateStart); // Format attendu : YYYY-MM-DD
        $dateFin = new DateTime($dateEnd);

        // Calculer la différence entre les deux dates
        $difference = $dateDebut->diff($dateFin);

        // Afficher la différence en jours
        return $difference->days;
    }
    public static function dateNowDate($format ="") {
        return ($format == "") ? date("Y-m-d") : date($format);
    }
    public static function ExplodeDateTimeNow($dateTime){
        $dateTimeArrayExplode= explode(' ',$dateTime);
        return [$dateTimeArrayExplode[0],$dateTimeArrayExplode[1]];
    }
    public static function ExplodeDate($date){
        $dateArrayExplode= explode('-',$date);
        return [$dateArrayExplode[0],$dateArrayExplode[1],self::ExplodeDateTimeNow($dateArrayExplode[2])[0]];
    }
    public static function ExplodeHour($hour){
        $hourArrayExplode= explode(':',$hour);
        return [$hourArrayExplode[0],$hourArrayExplode[1],$hourArrayExplode[2]];
    }
    public static function CompareDateEquale($date1,$date2){
        return $date1==$date2? true: false;
    }

    public static function CompareHourSecond($hours1,$hours2){
        return self::convertHourSecond($hours1)>self::convertHourSecond($hours2)? true: false;
    }

    /**
     * @param $hours 23:41:41
     * @return float|int|mixed
     */
    public static function convertHourSecond($hours){
        $arrayHour= self::ExplodeHour($hours);
        return $arrayHour[0]*3600+$arrayHour[1]*60+$arrayHour[2];
    }

    public  static  function CompareDateTimeWithSeconde($dateTime_first, $dateTime_second, $timeSeconde){

    }
    public static function getTimestamp(){
        return  DateTime::dateTime()->getTimestamp(); 
    }
    
    public static function YearToDay(){
        return date("Y");
    }
    public static function Day(){
        return date("d");
    }
    public static function month(){
        return date("m");
    }
    public static function HourNow(){
        return date("H:i");
    }
    /**
     * If $date_begin > $date_end
     * @param Date  $date_end
     * @param Date $date_end
     * @return boolean
     * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
     * @version V1.0.0
     * @copyright (c) 2019, b-Eugen
     */
    public static function dateCompare($date_begin, $date_end) {
        return date($date_end) > date($date_begin)? true: false;
    }
    public static function dateCompareEqual($date_begin, $date_end) {
        return date($date_end) == date($date_begin)? true: false;
    }
    public static function nameFile() {
        return self::getTimestamp().self::getTimestamp();
    }

}
