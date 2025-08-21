<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

namespace app\modules\v2\components;

use app\components\DateManager;
use app\components\StringManager;
use Exception;
use Yii;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * Make all methods for all actions the file manage file (create, delete, merge,redimension...)
 *
 * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
 * @version V1.0.0
 * @copyright (c) 2019,  Ngbwa Hugues
 */
class Filemanager {

    const EXTENSION_FILE_DOC_PDF=["pdf","PDF","DOC","doc","DOCX","docx","ODT","PPTX","PPT","ODP","XLS","XLSX","ODS"];
    const EXTENSION_FILE_PDF=["pdf","PDF"];
    const EXTENSION_FILE_DOC=["DOC","doc","DOCX","docx","ODT"];
    const EXTENSION_FILE_PPT=["PPTX","PPT","ODP"];
    const EXTENSION_FILE_XLS=["XLS","XLSX","ODS"];
    /**
     * ["PNG","png","JPG","jpg","JPEG","jpeg","PJPEG","pjpeg"]
     */
    const EXTENSION_FILE_IMG=["PNG","JPG","JPEG","PJPEG"];
    const EXTENSION_FILE_AUDIO=["MP3"];
    const EXTENSION_FILE_VIDEO=["MP4","AVI"];
    /**
     * List Extensions ["pdf","PDF","DOC","doc","DOCX","docx","PNG","png","JPG","jpg","JPEG","jpeg","PJPEG","pjpeg"
     */
    const EXTENSION_FILE_IMG_DOC_PDF=[
        "PDF",
        "DOC",
        "DOCX","ODT",
        "PPTX","PPT","ODP",
        "XLS","XLSX","ODS",
        "PNG","JPG","JPEG","PJPEG"];
    const IMAGE_POST_MAX_SIZE_WIDTH=1500;
    const IMAGE_POST_MAX_SIZE=5120;
    const IMAGE_POST_MAX_COMPRESS=90;
    const IMAGE_POST_MIN_COMPRESS=80;
    const IMAGE_POST_MAX_SKILL_DESkTOP=0.75;
    const IMAGE_POST_MAX_SKILL_MOBILE=0.50;
    /**
     * 0=>'Document',1=>'Groupe'
     */
    const TYPE_FILE=[0=>'Document',1=>'Groupe'];
    /**
     * 
     * Create a new file for translate
     * @param string $pathfilename
     * @param type $data
     * @return type 
     * @author Ngbwa Ngbwa Hugues ngbwahugues@gmail.com
     * @version V1.0.0
     * @copyright (c) 2019,  Ngbwa Hugues
     */
    public static function NewFileI18n($pathfilename,$data) {
        if(file_exists($pathfilename)){
            //update content  file
            return file_put_contents($pathfilename, $data)? true:false;
        }else{
           // create a new file and set content
            return fopen($pathfilename, '+x')? file_put_contents($pathfilename, $data) : false;
        }
    }
    
    /**
     *  Delete File
     * @param string $url Url of file
     * @return boolean
     * @author ngbwahugues@gmail.com 
     */
     public static function DeleteFile($url){
        if(file_exists($url) &&  unlink($url)){
            return true;
        }else{
            return false;
        }
    }
    /**
     *  Verify if file existe
     * @param string $url Url of file
     * @return boolean
     * @author ngbwahugues@gmail.com
     */
    public static  function ifUrlExiste($url) {
        if(file_exists($url)){
            return true;
        }else{
            return false;
        }
    }
    /**
     * Verify if folder exist 
     * @param string $path 
     * @return boolean
     * @author ngbwahugues@gmail.com
     */
    public static function IfFoderExiste($path) {
        if(file_exists($path)){
            return true;
        }elseif(mkdir("$path")){
            return true;
        }else{
            return false;
        } 
    }
    
    /**
     * Cut only name of file image with extension <.jpg>
     * @param string $data name of image with extension 
     * @return string
     * @author ngbwahugues@gmail.com
     */
    public static function getNameImage($data,$urlDefauld=true) {
        $data= explode('.jpg', $data);
        if($urlDefauld){
            return Yii::getAlias('@PathFilesOutSend').$data['0'];
        }else{
            return $data['0'];
        }

    }
    /**
     * 
     * @param type $name nom du fichier qui se trouve dans la base de données
     * @param type $format m=mobile | l=large
     * @return type array Cette fonction retourne la liste des sous images du nom passé en paramètre
     */
    public static function getAllImageForCurrentByVersion($data,$format='m',$urlDefauld=true) {
        $name= self::getNameImage($data,$urlDefauld);
        if($format=='m'):
            return [
                $name.'_m'.'.jpg',
                $name.'_min_m'.'.jpg',
            ];
        elseif ($format=='l') :
            return [
                $name.'_l'.'.jpg',
                $name.'_min_l'.'.jpg',
            ];

        endif;
    }

 
    /**
     * 
     * @param type $pathRoot  Path principal URL for all root file
     * @param type $pathInter Secondary root for current type file
     * @param type $nameAlias The name aliase 
     * @param type $attribute
     * @param type $quality
     * @param type $position_file_in_file_array
     * @return boolean Cette fonction est uniquement pour les modules : (Post) et Tous commentaire
     * @author ngbwahugues@gmail.com
     * @copyright (c) 2019, Ngbwa Hugues
     * @version 1.0 
     */
    public static function UploadImagesCompress(
                                                    $pathRoot,
                                                    $pathInter,
                                                    $nameAlias,
                                                    $attribute,
                                                    $position_file_in_file_array=0
                                                ){
        if(isset($_FILES[$attribute])){ // Vérification si un fichier a été envoyé
            try {

                //calcul du pourcentage de reduction de l'image
                $name=$pathInter.'/'. DateManager::getTimestamp().DateManager::getTimestamp();// définition du nom du fichier
                $fileinfo = getimagesize($_FILES[$attribute]["tmp_name"][$position_file_in_file_array]);
                // exception à ce niveau levée

            } catch (Exception $e) {
                return false;
            }
                list($width, $height) = $fileinfo;
                $skillImage=self::SetSkillImage($attribute,$width,$height);
                $data['name']= self::SaveFileFixeImageCompress($pathRoot, $attribute,$name ,$skillImage['quality'],$skillImage['skill_desktop_width'], $skillImage['skill_desktop_height'],$position_file_in_file_array); // Large pour ordinateur
                self::SaveFileFixeImageCompress($pathRoot, $attribute,$name.'_min_l' ,$skillImage['quality'],  Yii::getAlias('@'.$nameAlias.'_min_l_l'), Yii::getAlias('@'.$nameAlias.'_min_h_l'),$position_file_in_file_array);// Patit pour ordinateur
                self::SaveFileFixeImageCompress($pathRoot, $attribute,$name.'_m' ,$skillImage['quality'],  $skillImage['skill_mobile_width'], $skillImage['skill_mobile_height'],$position_file_in_file_array); // large pour mobile
                self::SaveFileFixeImageCompress($pathRoot, $attribute,$name.'_min_m' ,$skillImage['quality'],  Yii::getAlias('@'.$nameAlias.'_min_l_m'), Yii::getAlias('@'.$nameAlias.'_min_h_m'),$position_file_in_file_array); // Petit pour mobile
                $data['width']=$width;
                $data['height']=$height;
                return $data;
        }else
            return FALSE;
    }

    /**
     *  Cette méthode permet de compresser suivant une qualité de compression
     * et puis sauvegarder le fichier dans le serveur de Mendolearn
     * 
     * @param string $source_url : la source de l'image => $_FILES[$attribute]["tmp_name"]
     * @param sting $destination_url :  le chemin de destination du fichier
     * @param int $quality : le degré de compression de 0 à 100
     * @param int $new_largeur : la taille en largeur
     * @param int $new_auteur  : la taille en hauteur
     * @return boolean
     * @author ngbwahugues@gmail.com
     */
    public  static function Compress_image_resize_fixe($source_url, $destination_url, $quality,$new_largeur,$new_hauteur) {
        
        $info = getimagesize($source_url);
        ini_set('memory_limit', '-1');
        if($info['mime'] == 'image/jpeg')
        $image_source = imagecreatefromjpeg($source_url);
        elseif ($info['mime'] == 'image/gif')
        $image_source = imagecreatefromgif($source_url);
        elseif ($info['mime'] == 'image/png')
        $image_source = imagecreatefrompng($source_url);
        
        $destination = imagecreatetruecolor((int)$new_largeur, (int)$new_hauteur); // On crée la miniature vide

        // Les fonctions imagesx et imagesy renvoient la largeur et la hauteur d'une image
        $largeur_source = imagesx($image_source);
        $hauteur_source = imagesy($image_source);
        $largeur_destination = imagesx($destination);
        $hauteur_destination = imagesy($destination);
        
        imagecopyresampled($destination , $image_source  , 0,0, 0,0, $largeur_destination, $hauteur_destination, $largeur_source,$hauteur_source);
       
          if(imagejpeg($destination, $destination_url, $quality)){
             return $destination_url; 
          }else{
             return false; 
          }  
    }
         /**
     * Cette méthode permet de sauvegarder un fichier image dans le serveur tout en la compressant suivant une taille
     * bien definie
     * @param type $path
     * @param type $attribute
     * @param type $name
     * @param type $quality
     * @param type $largeur
     * @param type $hauteur
     * @return boolean
     * @author ngbwahugues@gmail.com
     * @copyright (c) 2018, Ngbwa  Ngbwa hugues
     */
    public static function SaveFileFixeImageCompress($path,$attribute,$name,$quality,$largeur,$hauteur,$position_file=0) {

        if(($_FILES[$attribute]["type"][$position_file] == "image/gif") || ($_FILES[$attribute]["type"][$position_file] == "image/jpeg") ||($_FILES[$attribute]["type"][$position_file] == "image/png") ||($_FILES[$attribute]["type"][$position_file] == "image/bmp") ||($_FILES[$attribute]["type"][$position_file] == "image/pjpeg")) {
            
            $chemin=$path .$name. '.jpg';
            $filename = self::Compress_image_resize_fixe($_FILES[$attribute]["tmp_name"][$position_file], $chemin, $quality,(int)$largeur,(int)$hauteur);
            if ($filename!=false) {
                return $name.'.jpg';
            }else{
                return false;
            }  
        }else{
                return false;
            } 
    }

        /**
     * 
     * @param type $path Le chemin ou localisation du fichier à supprimer: à recupérer dans le fichier des Alias Config/Bootstrap.php
     * @param type $nameFile Le nom du fichier à supprimer comme dans le model
     * @author ngbwahugues@gmail.com
     * @version 1.0 
     * @copyright (c) 2018, Ngbwa Hugues
     * @return boolean
     */
    public static function      DeleteFileWithChildren($path,$nameFile) {
        if(!$nameFile)
            return true;
        
        $nomFile= self::getNameImage($nameFile,false);
        $status=self::DeleteFile($path.$nameFile);
        $status=self::DeleteFile($path.$nomFile.'_min_l.jpg');
        $status=self::DeleteFile($path.$nomFile.'_m.jpg');
        $status=self::DeleteFile($path.$nomFile.'_min_m.jpg');
        
        return $status;
    }

    /**
     * 
     * @param type $path Le chemin (URL) Absolu de la racine de tous les fichiers
     * @param type $pathInterDoc Le chemin Relatif du fichier (DOC, PDF ou ...)en fonction du module concerné
     * @param type $pathInterImg Le chemin Relatif du fichier (JPG, PNG ...)en fonction du module concerné
     * @param type $attribute L'attribut qui est envoyé depuis le frontent (le champs du formulaire)
     * @param type $name Le nom que va porter le fichier : il est fabriqué dans la fonction < AfterSave()>
     * @return boolean Cette fonction retourne le chemin relatif du fichier envoyé ou False dans le cas ou l'envoie a échoué
     * @copyright (c) 2019, Hugues  Ngbwa
     * @author Hugues Ngbwa Ngbwa ngbwahugues@gmail.com
     */

    public static function UploadSimpleFile($path, $pathInterDoc, $attribute, $name) {
        if (!isset($_FILES[$attribute])) {
            return false;
        }
        
        $file = $_FILES[$attribute];
        $fichier = new \yii\web\UploadedFile([
            'name' => $file['name'],
            'tempName' => $file['tmp_name'],
            'type' => $file['type'],
            'size' => $file['size'],
            'error' => $file['error'],
        ]);
        
        $CurrentExtension = StringManager::uppercaseString($fichier->extension);
        
        if (in_array($CurrentExtension, self::EXTENSION_FILE_IMG_DOC_PDF)) {
            // Handle all allowed file types with the same path
            $pathInter = $pathInterDoc . '/';
            $fullDirectory = rtrim($path, '/\\') . '/' . $pathInter;
            
            // Create directory if it doesn't exist
            if (!FileHelper::createDirectory($fullDirectory)) {
                return false;
            }

            $data['file_type'] = self::setTypeFile($CurrentExtension);
            $data['file_size'] = $file['size'];
            $data['name_init'] = $file['name'];
            $namePath = $fullDirectory . $name . "." . $fichier->extension;
            
            if ($fichier->saveAs($namePath)) {
                $data['name'] = $pathInter . $name . "." . $fichier->extension;
                return $data;
            } else {
                return false;
            }  
        } else {
            return false;
        }                  
    }

    public static function UploadSimpleFile_old($path, $pathInterDoc, $attribute, $name) {
        if (!isset($_FILES[$attribute])) {
            return false;
        }
        
        $file = $_FILES[$attribute];
        $fichier = new \yii\web\UploadedFile([
            'name' => $file['name'],
            'tempName' => $file['tmp_name'],
            'type' => $file['type'],
            'size' => $file['size'],
            'error' => $file['error'],
        ]);
        
        $CurrentExtension = StringManager::uppercaseString($fichier->extension);
        
        if (in_array($CurrentExtension, self::EXTENSION_FILE_IMG_DOC_PDF)) {
            $pathInter = trim($pathInterDoc, '/') . '/';
            $fullDirectory = rtrim($path, '/\\') . DIRECTORY_SEPARATOR . $pathInter;
            
            // Création du répertoire si nécessaire
            if (!is_dir($fullDirectory)) {
                FileHelper::createDirectory($fullDirectory);
            }

            $data['file_type'] = self::setTypeFile($CurrentExtension);
            $data['file_size'] = $file['size'];
            $data['name_init'] = $file['name'];
            $namePath = $fullDirectory . $name . "." . $fichier->extension;
            
            if ($fichier->saveAs($namePath)) {
                // Retourne le chemin complet au lieu du chemin relatif
                $data['name'] = $namePath; // Chemin complet
                $data['relative_path'] = $pathInter . $name . "." . $fichier->extension; // Chemin relatif
                return $data;
            }
        }
        return false;
    }
    /**
     * @param $extension
     * @return string|null7
     */
    public static function setTypeFile($extension){

        switch ($extension):

            case  in_array($extension, self::EXTENSION_FILE_DOC) :
                $data='word';
                break;
            case  in_array($extension, self::EXTENSION_FILE_PDF) :
                $data='pdf';
                break;
            case  in_array($extension, self::EXTENSION_FILE_IMG) :
                $data='image';
                break;

            case  in_array($extension, self::EXTENSION_FILE_PPT) :
                $data='powerpoint';
                break;
            case  in_array($extension, self::EXTENSION_FILE_XLS) :
                $data='excel';
                break;

            default:
                $data=null;

        endswitch;
        return $data;
    }

    /**
     * @param $path
     * @param $pathInter
     * @param $attribute
     * @param $name
     * @return bool|string
     */
    public static function SaveFileNoCompressImage($path,$pathInter,$attribute,$name) {
        if(!ISSET($_FILES[$attribute])){
            return false;
        }
        $extensionImage = ["PNG","png","JPG","jpg","JPEG","jpeg","PJPEG","pjpeg"];
        $file = $_FILES[$attribute];
            $fichier= new \yii\web\UploadedFile( [
                    'name' => $file['name'],
                    'tempName' => $file['tmp_name'],
                    'type' => $file['type'],
                    'size' => $file['size'],
                    'error' => $file['error'],
                    ]);
           $CurrentExtension=$fichier->extension;
         if(in_array($CurrentExtension,$extensionImage)){
            $namePath=$path.$pathInter.'/'.$name.".".$fichier->extension;
             //if ($fichier->saveAs(Yii::getAlias('@UrlDocs').$name)) {
             if ($fichier->saveAs($namePath)) {
                 return $pathInter.'/'.$name.".".$fichier->extension;
            }else{
                return false;
            }  
         }else{
                return false;
         }  
                  
    }

    // Dans le contrôleur Yii2
    public static function actionGetFileForFormData($id, $filePath)
    {
        $normalizedPath = FileHelper::normalizePath($filePath);
        return $normalizedPath;
        // Verify file exists first
        if (!file_exists($normalizedPath)) {
            throw new \yii\web\NotFoundHttpException('File not found');
        }

        return [
            'filename' => basename($normalizedPath),
            'filetype' => mime_content_type($normalizedPath),
            'content' => base64_encode(file_get_contents($normalizedPath))
        ];
    }

    public static function getFileFromUrl_old($fileUrl)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $fileUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_MAXREDIRS, 3);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        
        $fileContent = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if ($httpCode !== 200 || curl_error($ch)) {
            curl_close($ch);
            throw new \yii\web\ServerErrorHttpException('Erreur de téléchargement: ' . curl_error($ch));
        }
        
        $contentType = curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        curl_close($ch);

        return [
            'filename' => basename(parse_url($fileUrl, PHP_URL_PATH)),
            'filetype' => $contentType,
            'content' => base64_encode($fileContent)
        ];
    }

    public static function getFileFromUrl(string $fileUrl): ?array
    {
        $ch = curl_init();
        curl_setopt_array($ch, [
            CURLOPT_URL            => $fileUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS      => 3,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_TIMEOUT        => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
        ]);

        $body = curl_exec($ch);
        $httpCode     = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $contentType  = curl_getinfo($ch, CURLINFO_CONTENT_TYPE) ?: 'application/octet-stream';
        $effectiveUrl = curl_getinfo($ch, CURLINFO_EFFECTIVE_URL) ?: $fileUrl;
        $errNo        = curl_errno($ch);
        $errMsg       = curl_error($ch);
        curl_close($ch);

        if ($errNo || $body === false || $httpCode >= 400) {
            return null;
            throw new \yii\web\ServerErrorHttpException('Erreur de téléchargement: ' . ($errMsg ?: "HTTP $httpCode"));
        }

        // Détecter le type si nécessaire via finfo (au cas où le header est générique)
        if ($contentType === 'application/octet-stream') {
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo) {
                    $detected = finfo_buffer($finfo, $body);
                    if ($detected) {
                        $contentType = $detected;
                    }
                    finfo_close($finfo);
                }
            }
        }

        // Déterminer un nom de fichier
        $name = basename(parse_url($effectiveUrl, PHP_URL_PATH) ?: '') ?: 'file';

        // Ajouter une extension si absente et qu’on peut la déduire du mime
        if (strpos($name, '.') === false) {
            $extMap = [
                'image/jpeg' => 'jpg',
                'image/png'  => 'png',
                'image/gif'  => 'gif',
                'application/pdf' => 'pdf',
                'text/plain' => 'txt',
            ];
            if (isset($extMap[$contentType])) {
                $name .= '.' . $extMap[$contentType];
            }
        }

        // Écrire dans un fichier temporaire
        $tmp = tempnam(sys_get_temp_dir(), 'dl_');
        if ($tmp === false || file_put_contents($tmp, $body) === false) {
            throw new \yii\web\ServerErrorHttpException('Impossible d’écrire le fichier temporaire.');
        }

        // ⚠️ Le fichier temporaire devra être supprimé (unlink) par l’appelant après envoi
        return [
            'file' => [
                'path' => $tmp,
                'name' => $name,
                'type' => $contentType ?: 'application/octet-stream',
            ],
        ];
    }



    public static function getFileFromLocalUrl($fileUrl)
    {
        // 1. Extraire le chemin relatif depuis l'URL
        $baseUrl = Yii::$app->request->hostInfo;
        $relativePath = str_replace($baseUrl, '', $fileUrl);
        
        // 2. Convertir en chemin physique
        $webroot = Yii::getAlias('@PathFiles');
        $filePath = $webroot . $relativePath;
        
        // 3. Normaliser le chemin (pour Windows/Linux)
        $normalizedPath = FileHelper::normalizePath($filePath);
        
        // 4. Vérifier que le fichier est bien dans webroot
        if (strpos($normalizedPath, $webroot) !== 0) {
            throw new \yii\web\ForbiddenHttpException('Accès non autorisé en dehors de webroot');
        }
        
        // 5. Vérifier l'existence du fichier
        if (!file_exists($normalizedPath)) {
            throw new \yii\web\NotFoundHttpException('Fichier introuvable');
        }
        
        // 6. Lire le contenu
        $content = file_get_contents($normalizedPath);
        if ($content === false) {
            throw new \yii\web\ServerErrorHttpException('Erreur de lecture du fichier');
        }
        
        return [
            'filename' => basename($normalizedPath),
            'filetype' => FileHelper::getMimeType($normalizedPath),
            'content' => base64_encode($content)
        ];
    }
        /**
     * -------- GESTION DES FICHIERS AUDIO 
     * 
     */
    
    /**
     *  Cette méthode sauvegarde un fichier audio sans compression en tenant compte des formats :
     *  "mp3",  
     * @param string $path
     * @param string $attribute
     * @param string $name
     * @return boolean
     * @author ngbwahugues@gmail.com
     */
    public static function SaveAudioFile($path,$attribute,$name) {
        $extension = array("mp3");
        if(!ISSET($_FILES[$attribute])){
            return false;
        }
        $file = $_FILES[$attribute];
        $fichier= new UploadedFile( [
                'name' => $file['name'],
                'tempName' => $file['tmp_name'],
                'type' => $file['type'],
                'size' => $file['size'],
                'error' => $file['error'],
                ]);
        if(in_array($fichier->extension,$extension)){
            $chemin=$path .$name.'.' . $fichier->extension;
            if ($fichier->saveAs($chemin)) {
                 // fichier uploader avec succès
                 return $name.'.'. $fichier->extension;
            }else{
                return false;
            } 
        }else{
            return false;
        }
                
    }

    /**
     * @param $attribute le fichier
     * @param $widthHeight la taille du fichier envoyé du front (152x124)
     * @return array|bool Cette fonction fixe les dimensions du fichier suivant sa taille et le type de device
     */
    public static function SetSkillImage($attribute,$width,$height){
        if(!ISSET($_FILES[$attribute])){
            return false;
        }
        $skillImage=[];
        if($_FILES[$attribute]['size']>self::IMAGE_POST_MAX_SIZE){
            // si la taille est supérieure à 3M compresser jusqu'à 80% sinon laisser celle par défaut
            $skillImage['quality']=self::IMAGE_POST_MIN_COMPRESS;
        }else{
            $skillImage['quality']=self::IMAGE_POST_MAX_COMPRESS;
        }
        if($width>self::IMAGE_POST_MAX_SIZE_WIDTH){
            // si la longueur est supérieure à 1500 réduire suivant le pourcentage indiqué
            $skillImage['skill_mobile_width']=self::IMAGE_POST_MAX_SKILL_MOBILE*$width;
            $skillImage['skill_mobile_height']=self::IMAGE_POST_MAX_SKILL_MOBILE*$height;
            $skillImage['skill_desktop_width']=self::IMAGE_POST_MAX_SKILL_DESkTOP*$width;
            $skillImage['skill_desktop_height']=self::IMAGE_POST_MAX_SKILL_DESkTOP*$height;
        }else{
            $skillImage['skill_mobile_width']=self::IMAGE_POST_MAX_SKILL_MOBILE*$width;
            $skillImage['skill_mobile_height']=self::IMAGE_POST_MAX_SKILL_MOBILE*$height;
            $skillImage['skill_desktop_width']=$width;
            $skillImage['skill_desktop_height']=$height;
        }
        return $skillImage;
    }
}
