<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\base\ActiveRecord;
use Yii;

/**
 * This is the model class for table "step_tontine".
 *
 * @property int $id
 * @property int $tontineId
 * @property string $start_at
 * @property string $name
 * @property string $end_at
 * @property int $status 
 * @property int $numberByRound
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property PayerReceiveTontine[] $payerReceiveTontines
 * @property Tontines $tontine
 * @property WantToPayReceiveTontine[] $wantToPayReceiveTontines
 */
class StepTontine extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'step_tontine';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId','name' ,'start_at', 'end_at'], 'required'],
            [['tontineId', 'status','numberByRound'], 'integer'],
            [['start_at', 'end_at', 'createdAt', 'updatedAt'], 'safe'],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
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
            'start_at' => 'Start At',
            'end_at' => 'End At',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[PayerReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerReceiveTontines()
    {
        return $this->hasMany(PayerReceiveTontine::class, ['stepTontineId' => 'id'])->where(
                                                                                            [
                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                            ])->orderBy("createdAt DESC");
    }

    /**
     * Gets query for [[Tontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontineId']);
    }
    
    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontines()
    {
        if(isset($_GET['memberId'])){
            return $this->hasMany(PayerTontine::class, ['stepTontineId' => 'id'])->where(
                [
                    'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                    'memberReceiveTontineId'=>$_GET['memberId'],
                    'fromTontine'=>1
                ])->orderBy("createdAt DESC");
        }
        return $this->hasMany(PayerTontine::class, ['stepTontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1
                                                                                    ])->orderBy("createdAt DESC");
    }
    /**
     * Gets query for [[WantToPayReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWantToPayReceiveTontines()
    {
        return $this->hasMany(WantToPayReceiveTontine::class, ['stepTontineId' => 'id']);
    }
    static function getEndModel($tontineId){
        return self::findOne(['status'=>1,'tontineId'=>$tontineId]);
    }
    
    public function beforeValidate()
    {
        if ($this->isNewRecord) {
            $this->numberByRound = 1 ;
        } 
        return true ;
    }
    /// ajouter le declencheur afterSave pour mettre l'ancienne phase a status=0
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            // id step exist for current tontine, close it before create the new 
            $modelExist = self::getEndModel($this->tontine->id);  
            if($modelExist!=null){
                $modelExist->status = 0;
                $modelExist->save(false);
            }
	    $this->createdAt = DateManager::dateNowDateTime();

	    $this->updatedAt = DateManager::dateNowDateTime();
            $this->tontine->is_open = 1 ;
            $this->tontine->save(false);
        } else {
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
