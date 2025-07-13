<?php

namespace app\modules\v2\base;

use app\modules\v2\modules\account\models\User;
use Yii;
use yii\rest\ActiveController;

/**
 * Base active controller for mendolearn api
 * 
 * This class defines all global features for all controllers in the mendolearn API.
 * 
 * @license http://www.mendolearn.com 
 */
class BaseActiveController extends ActiveController
{
    
    /**
     *
     * @var string the serialiser 
     */
    public $serializer = [
        //'class' => 'yii\rest\Serializer',
        'class' => 'app\modules\v2\base\Serializer',
        'collectionEnvelope' => 'items',
        'linksEnvelope' => 'links',
        'metaEnvelope' => 'meta',
        //'expandParam' => 'with',
    ];
    
    public function behaviors()
    {
        $behaviors = parent::behaviors();

        // remove authentication filter
        $auth = $behaviors['authenticator'];
        unset($behaviors['authenticator']);

        // add CORS filter
        $behaviors['corsFilter'] = [
            'class' => \yii\filters\Cors::className(),
            'cors' => [
                'Origin' => ['*'],
                //'Access-Control-Allow-Origin' => ['http://localhost:3000'],
                'Access-Control-Allow-Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'HEAD', 'OPTIONS'],
                'Access-Control-Request-Headers' => ['*'],
                'Access-Control-Allow-Credentials' => null,
                'Access-Control-Max-Age' => 86400,
                'Access-Control-Expose-Headers' => ['*'],
                'Access-Control-Allow-Headers' => ['*'],
            ]
        ];

        // re-add authentication filter
        $behaviors['authenticator'] = $auth;
        // avoid authentication on CORS-pre-flight requests (HTTP OPTIONS method)
        $behaviors['authenticator']['except'] = ['options'];

        return $behaviors;
    }
    public function beforeAction($action) 
    {
        if (!parent::beforeAction($action))
            return false;

        $this->setIdParam();
        $this->setTranslation($action);
        if (!Yii::$app->user->isGuest){
           // Yii::$app->user->identity->updateLastConnect();
        }
        return true;
    }


    /**
     * Si un éventuel paramètre de requête nommé id vaut `self`, on lui donne l'id de l'utilisateur connecté.
     */
    public function setIdParam()
    {
        if (!Yii::$app->user->isGuest and isset(Yii::$app->request->queryParams['id'])){
            $id = Yii::$app->request->queryParams['id'];
            $id = ($id == 'self') ? Yii::$app->user->id : $id;
            Yii::$app->request->setQueryParams(['id' => $id] + Yii::$app->request->queryParams) ; 
        }
    }
    public function setTranslation($action){
        if($action=='view'|| $action=='index'|| $action=='get'){

        }
    }
    
}
