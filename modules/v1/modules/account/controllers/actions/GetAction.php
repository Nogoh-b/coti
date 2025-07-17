<?php

namespace app\modules\v1\modules\account\controllers\actions;

use Yii;
use yii\web\ServerErrorHttpException;
use app\modules\v1\modules\modules\v1\modules\actors\models\Collaboration;
use yii\web\ForbiddenHttpException;
use app\modules\v1\modules\modules\v1\modules\actors\models\Actor;
use yii\web\NotFoundHttpException;
use yii\base\InvalidConfigException;

/**
 * Recherche une ressource particulière associée à un modèle donné.
 * 
 * Les paramètres de requête attendus ici sont :
 * - `id` : l'identifiant du modèle;
 * - `ressource` : contient le nom de la ressource sollicitée;
 * - `tag` : contient un paramètre facultatif qui sera envoyé au modèle.
 */
class GetAction extends \app\modules\v1\base\BaseAction
{
    
    /**
     * 
     * @return \yii\db\ActiveRecordInterface le modèle nouvellement créé
     * @throws ServerErrorHttpException s'il y'a une erreur lors l'opération
     */
    public function run()
    {
        $id = Yii::$app->request->queryParams['id'];
        $ressource = Yii::$app->request->queryParams['ressource'];
        $tag ='';
        if(ISSET(Yii::$app->request->queryParams['tag'])){
            $tag = Yii::$app->request->queryParams['tag'];
        }
        $model = $this->findModel($id);

        //remplace tous les traits d'unions par des espaces
        $methode = str_replace('-', ' ', $ressource); 
        //met la première lettre de chaque mot en majuscule
        $methode = ucwords($methode);
        //supprime les espaces et colle le préfixe `get`
        $methode = 'get'.str_replace(' ', "", $methode); 
        
        if($model->hasMethod($methode))
        {
            if($tag!==''){
                $data = $model->$methode($tag);
            }else{
                $data = $model->$methode();
            }

            if(!isset($model->errors['tag']))
            {
                //if ($data instanceof QueryInterface)
                try{
                    return $this->PrepareDataProvider($data);
                } catch (InvalidConfigException $e){
                  return $data;  
                }
                
            }            
        }
        //aucune ressource ne correspond au nom de ressource reçu.
        $this->notFound();
    }
      
    
}
