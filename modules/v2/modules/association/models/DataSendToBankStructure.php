<?php

namespace app\modules\v2\modules\association\models;

use app\components\DateManager;
use Yii;

/**
 * This is the model class for table "data_send_to_bank_structure".
 *
 * @property int $structureId
 * @property string $Bank
 * @property string $RIB
 * @property int $status
 * @property int $type
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property SendToBankStructure[] $sendToBankStructures
 * @property Associations $structure
 */
class DataSendToBankStructure extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_send_to_bank_structure';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['structureId', 'Bank', 'RIB'], 'required'],
            [['structureId', 'status','type'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['Bank'], 'string', 'max' => 200],
            [['RIB'], 'string', 'max' => 100],
            [['structureId'], 'unique'],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        unset(
            $fields['status'],
        );
        return $fields +[
            'send_bank_success'=>function ($model) {
                return $model->statsSendBankSuccess() ;
            },
            'send_bank_pending'=>function ($model) {
                return $model->statsSendBankPending();
            },
            'status' => function ($model) {
                return $model->status ? true : false ;
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'structureId' => 'Structure ID',
            'Bank' => 'Bank',
            'RIB' => 'Rib',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[SendToBankStructures]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSendToBankStructuresSuccess()
    {
        return $this->hasMany(SendToBankStructure::class, ['dataSendToBankId' => 'structureId'])->where(
                                                                                                        [
                                                                                                            'status'=>1,
                                                                                                        ])->orderBy("createdAt DESC");
    }
    public function getSendToBankStructuresPending()
    {
        return $this->hasMany(SendToBankStructure::class, ['dataSendToBankId' => 'structureId'])->where(
                                                                                                        [
                                                                                                            'status'=>0,
                                                                                                        ])->orderBy("createdAt DESC");
    }
    public function statsSendBankSuccess(){
        $countSendToBank = 0;
        $totalSendToBank = 0;
            $transactionsProject = [];
            $sendToBankModel =  $this->getSendToBankStructuresSuccess()->all();
            foreach ($sendToBankModel as $value) {
                $totalSendToBank = $totalSendToBank + $value->amount;
                $countSendToBank ++;
            }
        return ['amountSend'=>$totalSendToBank,'countSend'=>$countSendToBank,];
    }
    public function statsSendBankPending(){
        $countSendToBank = 0;
        $totalSendToBank = 0;
        $transactionsProject = [];
        $sendToBankModel =  $this->getSendToBankStructuresPending()->all();
        foreach ($sendToBankModel as $value) {
            $totalSendToBank = $totalSendToBank + $value->amount;
            $countSendToBank ++;
            
        }
        return ['amountSend'=>$totalSendToBank,'countSend'=>$countSendToBank,];
    }
    /**
     * Gets query for [[Structure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructure()
    {
        return $this->hasOne(Associations::class, ['id' => 'structureId']);
    }

    static function setDataBankSUbStrtucture($userId){
        $dataBankStrutureParent = Associations::findOne(['id'=>Yii::$app->user->id])->getDataSendToBankStructure()->one();
        if($dataBankStrutureParent == null){
            return true ;
        }
        $modelBank = new self();
        $modelBank->structureId = $userId ;
        $modelBank->Bank = $dataBankStrutureParent->Bank;
        $modelBank->RIB = $dataBankStrutureParent->RIB;
        $modelBank->status = $dataBankStrutureParent->status;
        $modelBank->save(false);
        return true ; 
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
