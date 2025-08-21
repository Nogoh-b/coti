<?php

namespace app\modules\v2\modules\association\models;

use Yii;

use app\components\DateManager;

/**
 * This is the model class for table "category".
 *
 * @property int $id
 * @property int $associationId
 * @property string $name
 * @property string $code
 * @property string $description
 * @property string $createdAt
 * @property string $updatedAt
 *
 * @property Associations $association
 * @property Projets[] $projets
 */
class Category extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'category';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['associationId', 'name', 'code'], 'required'],
            [['associationId'], 'integer'],
            [['description'], 'string'],
            [['createdAt', 'updatedAt'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['code'], 'string', 'max' => 30],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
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
            'name' => 'Name',
            'code' => 'Code',
            'description' => 'Description',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociation()
    {
        return $this->hasOne(Associations::class, ['id' => 'associationId']);
    }

    /**
     * Gets query for [[Projets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetsAll()
    {
        return $this->hasMany(Tontines::class, ['categoryId' => 'id'])->where(['status'=>Tontines::STATUS_VALIDATE]);
    }
    /**
     * Gets query for [[Projets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetsClose()
    {
        return $this->hasMany(Tontines::class, ['categoryId' => 'id'])->where(['status'=>Tontines::STATUS_CLOSE]);
    }

    public function getProjetsDataProvider()
    {
        $datas = [];
        $ids = [];
        $modelsPrivate=  Tontines::find()
            ->alias('t')
            ->select('*')
            ->innerJoin("member_projet mb","mb.projetId = t.id and mb.memberId =". Yii::$app->user->id ." and mb.status =1")
            ->Where(['t.categoryId'=>$this->id,'t.allPeopleSee'=>0,'t.status'=>Tontines::STATUS_VALIDATE])->all();

            $modelPublic = $this->hasMany(Tontines::class, ['categoryId' => 'id'])
                                ->where(['status'=>Tontines::STATUS_VALIDATE,'allPeopleSee'=>1])->all();


        
        foreach($modelPublic as $value){
            
            if(!in_array($value->id,$ids)){
                $ids [] = $value->id ;
                $datas[] = $value ;
            }
        }
        foreach($modelsPrivate as $value){
            if(!in_array($value->id,$ids)){
                $ids [] = $value->id ;
                $datas[] = $value ;
            }
        }
       
        return $datas ;

    }
    public function getProjetsDataProvider_()
    {
        $datas = [];
        $modelsPrivate=  Tontines::find()
            ->alias('t')
            ->select('*')
            ->innerJoin("member_projet mb","mb.projetId = t.id and mb.memberId =". Yii::$app->user->id ." and mb.status =1")
            ->Where(['t.categoryId'=>$this->id,'t.allPeopleSee'=>0,'t.status'=>Tontines::STATUS_VALIDATE]);

            $modelPublic = $this->hasMany(Tontines::class, ['categoryId' => 'id'])
                                ->where(['status'=>Tontines::STATUS_VALIDATE,'allPeopleSee'=>1]);


        
        foreach($modelPublic as $value){
            
                $datas[] = $value ;
        }
        foreach($modelsPrivate as $value){
                $datas[] = $value ;
        }
       
        return $datas ;

    }
    
    public function commissionsMcoti(){
        $commissions = 0 ;
        $transactionsOM = 0 ;
        $transactionsMOMO = 0 ;
        $amountOM = 0 ;
        $amountMOMO = 0 ; 
        $projets = $this->getProjetsAll()->all();
        foreach ($projets as $value) {
            $datasPaiement = PayerTontine::commissionsMcoti($value->id);
            $transactionsOM = $transactionsOM + $datasPaiement['transactions']['om'];
            $transactionsMOMO = $transactionsMOMO + $datasPaiement['transactions']['momo'];
            $amountOM = $amountOM + $datasPaiement['globalAmount']['om'];
            $amountMOMO = $amountMOMO + $datasPaiement['globalAmount']['momo'];
            $commissions = $commissions +  $datasPaiement ['commissions'];
       }

       return ['commissions'=>$commissions, 'transactions'=>['om'=>$transactionsOM,'momo'=>$transactionsMOMO], 'globalAmount'=>['om'=>$amountOM,'momo'=>$amountMOMO]] ;
    }

    public function commissionsMcotiDataLimit($date_start_recent,$date_end_recent){
        $commissions = 0 ;
        $transactionsOM = 0 ;
        $transactionsMOMO = 0 ;
        $amountOM = 0 ;
        $amountMOMO = 0 ;
        $projets = $this->getProjetsAll()->all();
        foreach ($projets as $value) {
            $datasPaiement = PayerTontine::CommissionsMcotiDataLimit($value->id,$date_start_recent,$date_end_recent); 
            $transactionsOM = $transactionsOM + $datasPaiement['transactions']['om'];
            $transactionsMOMO = $transactionsMOMO + $datasPaiement['transactions']['momo'];
            $amountOM = $amountOM + $datasPaiement['globalAmount']['om'];
            $amountMOMO = $amountMOMO + $datasPaiement['globalAmount']['momo'];
            $commissions = $commissions +  $datasPaiement['commissions'];
       }
       return ['commissions'=>$commissions, 'transactions'=>['om'=>$transactionsOM,'momo'=>$transactionsMOMO], 'globalAmount'=>['om'=>$amountOM,'momo'=>$amountMOMO]] ;
    }
    
    public function beforeSave($insert)
    {
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
