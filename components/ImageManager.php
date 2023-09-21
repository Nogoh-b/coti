<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\components;

use app\modules\v1\components\Filemanager;

   /**
     *
     * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
     * @version V1.0.0
     * @copyright (c) 2020, mendolearn
     */
class ImageManager {
    /**
     * Formatage du nom d'une image en version [mobile et large] format
     * @param type $stringImage le nom de l'image en base de donées
     * @return type Array [
     *
    'mobile'=>[ "ffgfgfgfg_m.jpg", "ffgfgfgfg_min_m.jpg"]
     *
     *             'large'=>["1548771116_l.jpg", "1548771116_min_l.jpg"]
     *
     *  ],
     */
    public static function imagesFormat($stringImage) {
        return $stringImage ?  ['mobile'=>Filemanager::getAllImageForCurrentByVersion($stringImage, 'm',false),
            'large'=>Filemanager::getAllImageForCurrentByVersion($stringImage, 'l',false)] : [];
    }
    /**
     * @return |null
     * @author hugues cédric ngbwahugues@gmail.com
     * @copyright Mendolearn Ltd
     * @version v1.0.0
     */
    public static function ImagesFormatModel($model,$name=null)
    {
        $images=null;
        if($model!=null){
            if($name!=null)
                $image= self::imagesFormat($name);
            else
                $image= self::imagesFormat($model->name);

            if(empty($image)){
                return null;
            }
            $images['id']=$model->id;
            $images['mobile']= $image['mobile'];
            $images['large']= $image['large'];
            $images['width']=$model->width;
            $images['height']=$model->height;
        }

        return $images;
    }
}
