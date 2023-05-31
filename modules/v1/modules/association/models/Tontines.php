<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "tontines".
 *
 * @property int $id
 * @property int $associationId
 * @property string|null $linkCodeCash
 * @property string|null $name
 * @property string|null $code
 * @property string|null $description
 * @property string|null $totalAmount
 * @property int|null $status
 * @property string|null $dateValidation
 * @property string $createdAt
 * @property string $updatedAt
 * @property string|null $deletedAt
 *
 * @property Associations $association
 * @property Personne[] $members
 * @property PayerTontine[] $payerTontines
 */
class Tontines extends \yii\db\ActiveRecord
{

    
    const STATUS_PENDING=0;
    const STATUS_VALIDATE=1;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tontines';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['associationId','name','description','totalAmount'], 'required'],
            [['associationId', 'status', 'totalAmount'], 'integer'],
            [['dateValidation', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['linkCodeCash', 'name', 'code', 'description'], 'string', 'max' => 255],
            [['linkCodeCash'], 'unique'],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        unset(
            $fields['associationId'],
            $fields['totalAmount'],
            $fields['tontineId']
        );
        return $fields +[
            'totalAmount'=>function ($model) {
                return (integer)$model->totalAmount;
            },
            'association'=>function ($model) {
                return $model->association;
            },
            'count_transaction'=>function ($model) {
                return $model->getPayerTontines()->count() ;
            },
            'count_member'=>function ($model) {
                return $model->getMembers()->count() ;
            },
            'montant_total'=>function ($model) {
                return $model->getTotalTransactAmount() ;
            },
            'montant_total_momo'=>function ($model) {
                return $model->getTotalTransactAmountProvider(PayerTontine::PROVIDER_MOMO) ;
            },
            'montant_total_om'=>function ($model) {
                return $model->getTotalTransactAmountProvider(PayerTontine::PROVIDER_OM) ;
            },
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'associationId' => 'Association ID',
            'linkCodeCash' => 'Link Code Cash',
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
            'totalAmount' => 'Total Amount',
            'status' => 'Status',
            'dateValidation' => 'Date Validation',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociation()
    {
        $model = $this->hasOne(Associations::class, ['id' => 'associationId'])->one();
        return ['id'=>$model->id,'name'=>$model->name];
    }

    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('payer_tontine', ['tontineId' => 'id']);
    }

    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontines()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS
                                                                                    ])->orderBy("createdAt DESC");
    }
    
    public function PayerTontinesLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS
                                                                                    ])
                                                                                    ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                    ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                    ->orderBy("createdAt DESC");
    }

    static function findById($id){
        return self::findOne(['id'=>$id]);
    }
    public function getTotalTransactAmount(){
        $totalAmount = 0 ;
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value){
            if($value->memberId == Yii::$app->user->id){
                    $totalAmount = $totalAmount + $value->amount;
            }elseif(Yii::$app->user->identity->role != 'member'){
                    $totalAmount = $totalAmount + $value->amount;
            }
        }
        return $totalAmount;
    }

    public function getTotalTransactAmountProvider($provider){
        $totalAmount = 0 ;
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value)
        {
            if($value->memberId == Yii::$app->user->id){
                if($value->provider == $provider){
                    $totalAmount = $totalAmount + $value->amount;
                }
            }elseif(Yii::$app->user->identity->role != 'member'){
                if($value->provider == $provider){
                    $totalAmount = $totalAmount + $value->amount;
                }
            }
        }
        return $totalAmount;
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
