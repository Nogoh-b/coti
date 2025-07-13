<?php

namespace app\modules\v2\modules\business\models;

use app\components\DateManager;
use app\modules\v2\base\ActiveRecord;
use app\modules\v2\modules\association\models\Associations;
use app\modules\v2\modules\association\models\PayerTontine;
use app\modules\v2\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "locationProductSend".
 *
 * @property int $id
 * @property int $structureId
 * @property string $name
 * @property string $code
 * @property int $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property MemberValidatorProduct[] $memberValidatorProducts
 * @property Personne[] $members
 * @property PayerTontine[] $payerTontines
 * @property Associations $structure
 */
class LocationProductSend extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'locationProductSend';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['structureId', 'name', 'code'], 'required'],
            [['structureId', 'status'], 'integer'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 50],
            [['structureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['structureId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();
        //$amountEpargne = $this->getTotalTransactAmountProviderEpargne();
        return $fields +[
            'structure'=>function ($model) {
                return[
                    'id'=> $model->structureId,
                    'name'=> $model->structure->name
                ] ;
            }

        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'structureId' => 'Structure ID',
            'name' => 'Name',
            'code' => 'Code',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[MemberValidatorProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberValidatorProducts()
    {
        return $this->hasMany(MemberValidatorProduct::class, ['locationProductSendId' => 'id'])->where(['status'=>1])->orderBy('updatedAt DESC');
    }

    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('memberValidatorProduct', ['locationProductSendId' => 'id']);
    }

    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontines()
    {
        return $this->hasMany(PayerTontine::class, ['locationProductSendId' => 'id'])->where(['gold'=>1,'statusProduct'=>0,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orderBy('updatedAt DESC');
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
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->createdAt = DateManager::dateNowDateTime();
        } else {
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
    
}
