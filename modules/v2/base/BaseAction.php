<?php


namespace app\modules\v2\base;

use Yii;
use yii\base\InvalidValueException;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\UnauthorizedHttpException;

/**
 * Description of BaseAction
 *
 * @author sheriff
 */
class BaseAction extends \yii\rest\Action
{


    /**
     * @param $list_id
     * @param $Resource Le chemin de la ressource à renvoyer la liste
     * @return array
     */
    public static function PrepareListResourceFromId($list_ids, $Resource){
        return  $Resource::find()->where(['in', 'id', $list_ids]);
    }
    public static function PrepareListResourceFromIdGetDataAll($list_ids, $Resource){
        return  $Resource::find()->where(['in', 'id', $list_ids])->all();
    }
    /**
     * @param $query
     * @return object
     * @throws \yii\base\InvalidConfigException
     */
    public static function PrepareDataProvider($query)
    {
        $requestParams = Yii::$app->getRequest()->getQueryParams();
        return Yii::createObject([
                'class' => \yii\data\ActiveDataProvider::className(),
                'query' => $query,
                'pagination' => [
                    'params' => $requestParams,
                ],
                'sort' => [
                    'params' => $requestParams,
                ],

        ]);
    }

    public static function PrepareArrayProvider($query)
    {
        $requestParams = Yii::$app->getRequest()->getQueryParams();
        return Yii::createObject([
            'class' => \yii\data\ArrayDataProvider::className(),
            'pagination' => [
                'params' => $requestParams,
            ],
            'sort' => [
                'params' => $requestParams,
            ],

        ]);
    }
    /**
     * @param string $message
     * @throws NotFoundHttpException
     */
    public function notFound($message = 'Page not found.')
    {
        throw new NotFoundHttpException(Yii::t('app', $message));
    }

    /**
     * @param string $message
     * @throws ServerErrorHttpException
     */
    public function serverError($message = 'Operation failed for unknown reason.')
    {
        throw new ServerErrorHttpException(Yii::t('app', $message));
    }

    public function Unauthorize($message = 'Unauthorize this action or Token expired.')
    {
        throw new UnauthorizedHttpException(Yii::t('app', $message));
    }
    public function InvalidValue($message = 'Invalid value.')
    {
        throw new InvalidValueException(Yii::t('app', $message));
    }
    /**
     * @param string $message
     * @throws ForbiddenHttpException
     */
    public function forbidden($message = 'You are not allow to perform this action.')
    {
        throw new ForbiddenHttpException(Yii::t('app', $message));
    }

       /**
     * This function get Data come from POST method when you use Raw in JSON 
     * Protocole: if post() don't work you can use this function
     *cl
     * @return array()
     */
    public  function  stringToArrayRawDataBody(){
        
        $request = Yii::$app->request;
        $data =$request->getRawBody();
    
        $data=str_replace("\r\n   ",'',$data);
        $data=str_replace("[",'',$data);
        $data=str_replace("]",'',$data);
        $data=str_replace(" ",'',$data);

       $data=explode(',',$data) ;
        $result= array();
        foreach ($data as $value ) {
           $result[]=intval($value);
        }

        return array_reverse($result) ;
    }
}
