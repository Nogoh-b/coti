<?php

namespace app\modules\v1\modules\association\models;

use Yii;
use app\modules\v1\components\Filemanager;
/**
 * This is the model class for table "document_Tontine".
 *
 * @property int $id
 * @property int $tontineId
 * @property string $file
 * @property string $height
 * @property string $width
 * @property string $table
 * @property string $mobile
 *
 * @property Tontine $Tontine
 */
class DocumentTontine extends \app\modules\v1\base\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'document_Tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId'], 'required'],
            [['tontineId'], 'integer'],
            [['file'], 'string'],
            [['width','height'], 'integer'],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::className(), 'targetAttribute' => ['tontineId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tontineId' => 'Tontine ID',
            'file' => 'File',
        ];
    }
    
    public function fields() {
        $fields = parent::fields();
        unset($fields['id'], $fields['tontineId'], $fields['file']);
       /*return ['images' => function ($model) {
                return $model->imagesFormat($model->file) ;
            }];
        * 
        */
        return $fields;
    }
    
    public function mobile() {
        return Filemanager::getAllImageForCurrentByVersion($this->file, 'm');
    }
    
    public function table() {
        return Filemanager::getAllImageForCurrentByVersion($this->file, 'l');
    }
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::className(), ['id' => 'tontineId']);
    }

    static function addDocument($tontineId,$attribute){

        if (isset($_FILES[$attribute])) { // Si le formulaire est envoyé
            $Tontine = Tontines::findOne(['id' => $tontineId]);
            $fichier_temp = $_FILES[$attribute]['tmp_name'];
            // lever une exception à ce niveau
            $totalFileSend = count($fichier_temp);
            for ($i = 0; $i < $totalFileSend; $i++) {
                $documentTontine = new DocumentTontine();
                $documentTontine->tontineId = $tontineId;
                // upload du fichier encours dans le tableau $fichier_temp
                $data = $Tontine->saveFile($i,$attribute);
                $documentTontine->file = $data['name'];
                $documentTontine->width = $data['width'];
                $documentTontine->height = $data['height'];
                $documentTontine->save(false);
            }
        }
        return true;
    }

    public function beforeDelete() {
        parent::beforeDelete();
        //suppression du document physique
        Filemanager::DeleteFileWithChildren(Yii::getAlias('@PathFiles'),$this->file);
        return true;
    }
}
