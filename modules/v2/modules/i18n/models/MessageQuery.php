<?php

namespace app\modules\v2\modules\i18n\models;

use app\modules\v2\components\Filemanager;
use yii\web\NotFoundHttpException;

/**
 * This is the ActiveQuery class for [[Message]].
 *
 * @see Message
 */
class MessageQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return Message[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return Message|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }

    /**
     * @param $id
     * @return string
     */
    public static function getCurrentTranslationById($id) {
        $message =Message::find()->where(['id' => $id])->one();
        return $message?$message->translation:'';
    }
    /**
     * Generation the file translation only for language
     * @param type $language
     * @return type
     */
    public function GenerateFileForLanguage($lang) {
        // fill all data from relation parameter
        $dataToSetFileInter= "<?php \n\n"
            . ""
            . ""
            . ""
            . ""
            . ""
            . "return [\n\n"
            . "     ";
        $dataToSetFile =$dataToSetFileInter;
        $modelMassageSource= SourceMessage::find()->all();
        //$modelMassageSource= ["typeentreprise","level","profession","domain"];
        foreach ($modelMassageSource as $value) {
            $modelMassageSourceSecond= SourceMessage::findAll(['category'=>$value->category]);
            foreach ($modelMassageSourceSecond as $valueSeconde) {

                $dataToSetFile .='"'.$valueSeconde->message .'"=>'.'"'.self::getCurrentTranslationById($valueSeconde->id).'",'."\n";
            }
            Filemanager::NewFileI18n(\Yii::getAlias("@PathMessagei18n").$lang.'/'.$value->category.".php", $dataToSetFile."\n];");
            $dataToSetFile=$dataToSetFileInter;
        }
    }
    /**
     * Verifiry if one texte is ready translate in language parameter
     * @param type $id texte to test if it is ready translate
     * @param type $lang
     * @return type
     */
    public function VerifyIfTranslateToLanguage($id,$lang) {
        return !Message::findOne(["id"=>$id,"language"=>$lang])? true : false;
    }
    public  function findByLanguage($id,$lang){
        $model=self::where(['id'=>$id,'language'=>$lang])->one();
        if($model===null){
            throw new NotFoundHttpException("Object not found: $id,$lang");
        }
        return $model;
    }
}
