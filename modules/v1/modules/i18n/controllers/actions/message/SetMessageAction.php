<?php

namespace app\modules\v1\modules\i18n\controllers\actions\message;

use app\modules\v1\modules\i18n\models\Message;
use yii\db\IntegrityException;
use yii\web\NotFoundHttpException;

class SetMessageAction extends \app\modules\v1\base\BaseAction
{
    
    public function run()
    {
        $lang= \Yii::$app->request->getBodyParam('language');
        $id= \Yii::$app->request->getBodyParam('id');
        $translation= \Yii::$app->request->getBodyParam('translation');
        try {
            $model=Message::find()->findByLanguage($id,$lang);
            $model->translation=$translation;
        } catch (NotFoundHttpException $exc) {
            $model = new $this->modelClass;
            $model->load(\Yii::$app->getRequest()->getBodyParams(), '');
        }
        try{
            if($model->save(false))
            {
                return true;
            }
            elseif(!$model->hasErrors()){

            }
        }catch (IntegrityException $exc){
            $this->serverError("Erreur d'intégrité");
        }

        return $model;
    }
}
