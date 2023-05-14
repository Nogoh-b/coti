<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\admin\models\Documents;
use app\modules\v1\modules\location\models\District;
use app\modules\v1\modules\personne\models\Personne;
use Yii;

/**
 * This is the model class for table "associations".
 *
 * @property int $id
 * @property int|null $districtId
 * @property string|null $name
 * @property string|null $description
 * @property string|null $code
 * @property string|null $phone1
 * @property string|null $phone2
 * @property string|null $logo
 * @property string $status 0= pendding
 1= valide
 2= desactived
 * @property string|null $dateValidation
 * @property string $createdAt
 * @property string $updatedAt
 * @property string|null $deletedAt
 *
 * @property AssociationDocuments[] $associationDocuments
 * @property AssociationMembers[] $associationMembers
 * @property District $district
 * @property Documents[] $documents
 * @property User $id0
 * @property Personne[] $members
 * @property Tontines[] $tontines 
 */
class Associations extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'associations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'districtId', 'name'], 'required'],
            [['id', 'districtId','status'], 'integer'],
            [['description'], 'string'],
            [['dateValidation', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['name', 'code', 'phone1', 'phone2', 'logo'], 'string', 'max' => 255],
            [['id'], 'unique'],
            [['districtId'], 'exist', 'skipOnError' => true, 'targetClass' => District::class, 'targetAttribute' => ['districtId' => 'id']],
            [['id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id' => 'id']],
        ];
    }
    public function fields() {
        $stats = $this->getStats();
        $fields=parent::fields();
        unset(
            $fields['districtId'],
            $fields['parent_id']
        );
        return $fields +[
            'localisation'=>function ($model) {
                return $model->district ;
            },
            'tontines'=>function ($model) {
                return $model->tontines ;
            },
            'count_member'=>function ($model) {
                return (integer)$model->getMembers()->count() ;
            },
            'montant_total'=>function ($stats) {
                return $stats['global'] ;
            },
            'montant_total_momo'=>function ($stats) {
                return $stats['MOMO'] ;
            },
            'montant_total_om'=>function ($stats) {
                return $stats['OM'] ;
            },
        ];
    }
    public function extraFields()
    {
        return [
            'documents',
            'members-validate',
            'members-pending',
            'members-eject',
            'members',
            'tontines'
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'districtId' => 'District ID',
            'name' => 'Name',
            'description' => 'Description',
            'code' => 'Code',
            'phone1' => 'Phone1',
            'phone2' => 'Phone2',
            'logo' => 'Logo',
            'status' => 'Status',
            'dateValidation' => 'Date Validation',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[AssociationDocuments]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociationDocuments()
    {
        return $this->hasMany(AssociationDocuments::class, ['associationId' => 'id']);
    }

    /**
     * Gets query for [[AssociationMembers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(AssociationMembers::class, ['associationId' => 'id']);
    }

    public function getMembersValidate($status=1)
    {
        return $this->hasMany(AssociationMembers::class, ['associationId' => 'id'])->where(['status'=>$status]);
    }

    public function getMembersPending($status=0)
    {
        return $this->hasMany(AssociationMembers::class, ['associationId' => 'id'])->where(['status'=>$status]);
    }
    
    public function getMembersEject($status=2)
    {
        return $this->hasMany(AssociationMembers::class, ['associationId' => 'id'])->where(['status'=>$status]);
    }

    /**
     * Gets query for [[District]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDistrict()
    {
        return $this->hasOne(District::class, ['id' => 'districtId']);
    }

    /**
     * Gets query for [[Documents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocuments()
    {
        return $this->hasMany(Documents::class, ['id' => 'documentId'])->viaTable('association_documents', ['associationId' => 'id']);
    }

    /**
     * Gets query for [[Id0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getId0()
    {
        return $this->hasOne(User::class, ['id' => 'id']);
    }

    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
    
    public function getMembersValidate()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members',
                                                        ['associationId' => 'id'],
                                                        function($query) {
                                                            $query->andOnCondition(['status' =>AssociationMembers::STATUS_VALIDATE]);
                                                        })->orderBy('name, first_name DESC');
    }
    public function getMembersPending()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members',
                                                        ['associationId' => 'id'],
                                                        function($query) {
                                                            $query->andOnCondition(['status' =>AssociationMembers::STATUS_PENDING]);
                                                        })->orderBy('name, first_name DESC');
    }
    public function getMembersEject()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members',
                                                        ['associationId' => 'id'],
                                                        function($query) {
                                                            $query->andOnCondition(['status' =>AssociationMembers::STATUS_EJECT]);
                                                        })->orderBy('name, first_name DESC');
    }
    public function getMembers0()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members',['associationId' => 'id'])->orderBy('name, first_name DESC');
    }
     */
    /**
     * Gets query for [[Tontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontines()
    {
        return $this->hasMany(Tontines::class, ['associationId' => 'id']);
    }

    public  function getStats(){
        $totalGlobal = 0 ;
        $totalMOMOGlobal = 0 ;
        $totalOMGlobal = 0 ;
        $tontines =  $this->getTontines()->all();

        foreach ($tontines as $value) {
            $totalGlobal = $totalGlobal + $value->getTotalTransactAmount();
            $totalGlobal = $totalGlobal + $value->getTotalTransactAmountProvider(PayerTontine::PROVIDER_MOMO);
            $totalGlobal = $totalGlobal + $value->getTotalTransactAmountProvider(PayerTontine::PROVIDER_OM);
        }
        return ['global'=>$totalGlobal,'OM'=>$totalOMGlobal,'MOMO'=>$totalMOMOGlobal];
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $this->status = 0;
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
