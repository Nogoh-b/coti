<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\components\ImageManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\components\Filemanager;
use app\modules\v1\modules\account\models\Image;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\loans\models\TransactionDepositLoans;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\wallet\models\WalletTransaction;
use Yii;

/**
 * This is the model class for table "tontines".
 *
 * @property int $id
 * @property int $associationId
 * @property int|null $categoryId 
 * @property string|null $linkCodeCash
 * @property string|null $name
 * @property string|null $image
 * @property string|null $code
 * @property string|null $description 
 * @property string|null $totalAmount
 * @property string|null $amountParrainSend
 * @property string|null $amountParrainMin
 * @property int|null $set_amount
 * @property string|null $totalTarget
 * @property int|null $status
 * @property int|null $is_open
 * @property int|null $allPeopleSee 
 * @property int|null $commission
 * @property int|null $is_tontine
 * @property int|null $can_pay_other
 * @property int|null $amountBreackTontine
 * @property string|null $dateValidation
 * @property string|null $dateClose
 * @property int|null $expressLoansAmount 
 * @property int|null $penalitiesLoansAmount
 * @property int|null $amountLoans
 * @property int|null $type 0=standard, 1=tontine, 2=loans, 3=deposit
 * @property string $createdAt 
 * @property string $dateExpired 
 * @property string $updatedAt
 * @property string|null $deletedAt
 *
 * @property Associations $association
 * @property Personne[] $members
 * @property PayerTontine[] $payerTontines
 * @property MemberProjet[] $memberProjets
 * @property Personne[] $personnes
 * @property PayerReceiveTontine[] $payerReceiveTontines
 * @property StepTontine[] $stepTontines
 * @property ProjetActiviteStructure[] $projetActiviteStructures
 * @property WantToPayReceiveTontine[] $wantToPayReceiveTontines
 * @property Category $category
 * @property TransactionDepositLoans[] $transactionDepositLoans
 */
class Tontines extends ActiveRecord
{

    
    const STATUS_PENDING=0;
    const STATUS_VALIDATE=1;
    const STATUS_CLOSE=2;
    const STATUS_VISIBILITY_NO=0;
    const STATUS_VISIBILITY_YES=1;
    const TYPE_PROJET_STANDARD = 0;
    const TYPE_PROJET_TONTINE = 1;
    const TYPE_PROJET_LOANS = 2;
    const TYPE_PROJET_DEPOSIT = 3;
    const TYPE_PROJET_SALE = 5;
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
            [['associationId','name','description','totalAmount','totalTarget','categoryId'], 'required'],
            [['associationId', 'categoryId','totalAmount','totalTarget','amountBreackTontine', 'expressLoansAmount','penalitiesLoansAmount','amountLoans','amountParrainMin','amountParrainSend'], 'integer'],
            [['dateValidation','dateClose', 'createdAt','dateExpired', 'updatedAt', 'deletedAt'], 'safe'],
            [['linkCodeCash', 'name', 'code', 'description'], 'string', 'max' => 255],
            [['linkCodeCash'], 'unique'],
            ['visibility', 'in', 'range' => [self::STATUS_VISIBILITY_YES, self::STATUS_VISIBILITY_NO]],
            ['can_pay_other', 'in', 'range' => [self::STATUS_VISIBILITY_YES, self::STATUS_VISIBILITY_NO]],
            ['status', 'in', 'range' => [self::STATUS_CLOSE, self::STATUS_PENDING,self::STATUS_VALIDATE]],
            ['allPeopleSee', 'in', 'range' => [0, 1]],
            ['commission', 'in', 'range' => [0, 1]],
            ['type', 'in', 
                    'range' => 
                    [
                        self::TYPE_PROJET_DEPOSIT, 
                        self::TYPE_PROJET_LOANS,
                        self::TYPE_PROJET_STANDARD,
                        self::TYPE_PROJET_TONTINE,
                        self::TYPE_PROJET_SALE
                    ]
            ],
            ['is_open', 'in', 'range'  => [self::STATUS_VISIBILITY_YES, self::STATUS_VISIBILITY_NO]],
            ['is_tontine', 'in', 'range'  => [self::STATUS_VISIBILITY_YES, self::STATUS_VISIBILITY_NO]],
            ['status', 'in', 'range' => [self::STATUS_CLOSE, self::STATUS_PENDING,self::STATUS_VALIDATE]],
            ['allPeopleSee', 'in', 'range' => [0, 1]],
            ['commission', 'in', 'range' => [0, 1]],
            ['is_tontine', 'in', 'range' => [0, 1]],
            ['set_amount', 'in', 'range' => [0, 1]],
            [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
            [['categoryId'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['categoryId' => 'id']], 
        ];
    }
    public function fields() {

        $fields=parent::fields();
        
        unset(
            $fields['associationId'],
            $fields['totalAmount'],
            $fields['visibility'],
            $fields['status'],
            $fields['allPeopleSee'],
            $fields['totalTarget'],
            $fields['tontineId'],
            $fields['categoryId'],
            $fields['amountLoans'],
            $fields['amountParrainMin'],
            $fields['amountParrainSend'],
            $fields['penalitiesLoansAmount'],
            $fields['expressLoansAmount'],
            $fields['type'],
            $fields['image'],
            $fields['set_amount'],
        );
        return $fields +[
            'totalAmount'=>function ($model) {
                return (integer)$model->totalAmount;
            },
            'amountParraiSend'=>function ($model) {
                return (integer)$model->amountParrainSend;
            },
            'amountParrainMin'=>function ($model) {
                return (integer)$model->amountParrainMin;
            },
            'totalTarget'=>function ($model) {
                return (integer)$model->totalTarget;
            },
            'amountLoans'=>function ($model) {
                return (integer)$model->amountLoans;
            },
            'penalitiesLoansAmount'=>function ($model) {
                return (integer)$model->penalitiesLoansAmount;
            },
            'expressLoansAmount'=>function ($model) {
                return (integer)$model->expressLoansAmount;
            },
            'type'=>function ($model) {
                return (integer)$model->type;
            },
            'canSetAmount'=>function ($model) {
                return (integer)$model->set_amount;
            },
            'categorie'=>function ($model) {
                return $model->category;
            },
            'association'=>function ($model) {
                return $model->association;
            },
            'count_transaction'=>function ($model) {
                return $model->getPayerTontines()->count() ;
            },
            'count_transaction_pending'=>function ($model) {
                return $model->getPayerTontinesPending()->count() ;
            },
            'count_member'=>function ($model) {
                return $model->getMembers()->count() ;
            },
            'montant_total'=>function ($model) {
                return $model->getTotalTransactAmount() ;
            },
            'montant_total_momo'=>function ($model) {
                return $model->TotalTransactAmountProvider(PayerTontine::PROVIDER_MOMO) ;
            },
            'montant_total_om'=>function ($model) {
                return $model->TotalTransactAmountProvider(PayerTontine::PROVIDER_OM) ;
            },
            'statsCurrentGoldAmount'=>function ($model){
                if($model->type==Tontines::TYPE_PROJET_SALE){
                    return $model->TotalAmountProviderCurrentGolds();
                }else{
                    return null;
                }
            },
            'status'=>function ($model) {
                return $model->status ;
            },
            'visibility_montant_global'=>function ($model) {
                return $model->visibility ? $model->TotalTransactAmountProjet() : false ; 
            },
            'visibility_amount'=>function ($model) {
                return $model->visibility ? [
                    'status'=>true,
                    'amount'=>$model->TotalTransactAmountProjet()
                ] : [
                    'status'=>false,
                    'amount'=>null
                ] ;
            },
            'tontine_stats'=>function ($model) {
                if($model->is_tontine==1 ){
                    //if(MemberProjet::memberExistValidate(Yii::$app->user->id,$model->id)!= null OR $model->associationId == Yii::$app->user->id){
                        /*if(MemberProjet::ifMember(Yii::$app->user->id,$model->id)!= null OR $model->associationId == Yii::$app->user->id){
                            
                        }*/
                        return  [
                            'global'=>$model->totalTransactionCotisation(),
                            'current'=>$model->totalTransactionCotisationCurrent()
                        ];
                    //}
                }
                return null ;
            },
            'loans_stats'=>function ($model) {
                if($model->type==2 ){
                    return  [
                        'global'=>$model->totalTransactionLoans(),
                        'current'=>$model->totalTransactionLoansCurrent()
                    ];
                }
                return null ;
            },
            'validate_clause_cotisation'=>function ($model) {
                if($model->is_tontine==1){
                    $member = MemberProjet::memberExistValidate(Yii::$app->user->id,$model->id);
                    if($member != null){
                        return $member->clause === 1 ? true : false ;
                    }
                }
                return null ;
            },
            'count_note_activity'=>function ($model) {
                return $model->countNoteActivities() ;
            },
            'count_activity'=>function ($model) {
                return $model->getProjets()->count() ;
            },
            'allPeopleSee'=>function ($model) {
                return $model->allPeopleSee ;
            },
            'image' => function ($model) {
                return $model->getImages() ;
            },
            
            'Url' =>function(){
                return [
                    'Base'=> Yii::getAlias('@PathFilesOutSend'),
                    'PartialPost' =>Yii::getAlias('@PathPost')
                ] ;
            }
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentTontines($tag=1)
    {
        return $this->hasMany(DocumentTontine::className(), ['tontineId' => 'id']);
    }
    public function getImages($tag=1)
    {
        $docs= $this->getDocumentTontines()->all();
        $imagesAll=[];
        foreach ($docs as $value) {
            $imagesAll[]=ImageManager::ImagesFormatModel($value,$value->file);
        }
        return $imagesAll;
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
    }  /**
    * Gets query for [[Association]].
    *
    * @return \yii\db\ActiveQuery
    */
   public function getAssociationUser()
   {
       return $this->hasOne(Associations::class, ['id' => 'associationId'])->one();
   }
    /**
    * Gets query for [[Category]].
    *
    * @return \yii\db\ActiveQuery
    */

    public function getCategory()
    { 
        return $this->hasOne(Category::class, ['id' => 'categoryId']);
    }
    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('payer_tontine', ['tontineId' => 'id'],function($query) {
                                                                                                        $query->andOnCondition(['status' =>PayerTontine::PAYMENT_STATUS_SUCCESS]);
                                                                                                    })->orderBy("name, first_name ASC");
    }
    

    /**
     * Gets query for [[MemberProjets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberProjets()
    {
        return $this->hasMany(MemberProjet::class, ['projetId' => 'id'])->where(['status'=>1])->orderBy("orderMember ASC");
    }
    /**
     * Gets query for [[MemberProjets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberProjetsDesable()
    {
        return $this->hasMany(MemberProjet::class, ['projetId' => 'id'])->where(['status'=>0])->orderBy("orderMember ASC");
    }
      /**
     * Gets query for [[PayerReceiveTonines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerReceiveTontines()
    {
        return $this->hasMany(PayerReceiveTontine::class, ['tontineId' => 'id'])->where(
            [
                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
            ])->orderBy("createdAt DESC");
    }
    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPersonnes()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('member_projet', ['projetId' => 'id'],function($query) {
                                                                                                                        $query->andOnCondition(['status' =>1]);
                                                                                                                    })->orderBy("name ASC");
    }


    /**
     * Gets query for [[TransactionDepositLoans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionDepositLoans()
    {
        return $this->hasMany(TransactionDepositLoans::class, ['projectId' => 'id'])->orderBy("createdAt DESC");
    }
    public function getTransactionDepositLoansLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(TransactionDepositLoans::class, ['projectId' => 'id'])->where(
                                                                                            [
                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_PENDING,
                                                                                               
                                                                                            ])
                                                                                    ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                    ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                    ->orderBy("createdAt  DESC");
    }

    /**
    * Gets query for [[TransactionDepositLoans]].
    *
    * @return \yii\db\ActiveQuery
    */
   public function getTransactionDepositLoansSuccess()
   {
       return $this->hasMany(TransactionDepositLoans::class, ['projectId' => 'id'])->where(
           [
               //'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
               'statusloans'=>1
           ])->orderBy("createdAt DESC");;;
   }
    /**
     * Gets query for [[TransactionDepositLoans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionDepositLoansPending()
    {
        return $this->hasMany(TransactionDepositLoans::class, ['projectId' => 'id'])->where(
            [
                //'status'=>PayerTontine::PAYMENT_STATUS_PENDING,
                'statusloans'=>0
            ])->orderBy("createdAt DESC");;
    }

    /**
     * Gets query for [[WalletTransactions]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWalletTransactions()
    {
        return $this->hasMany(WalletTransaction::class, ['tontineId' => 'id']);
    }

    

    public function setProgrammationOrderReceiveTontine(){
        $memberTontines = $this->memberProjets;
        $modelActiveStep = StepTontine::getEndModel($this->id);
        $order = 1 ; 
        $cpt = $modelActiveStep->numberByRound;
        
        foreach($memberTontines as $value){
            //$modelmemberTontine = MemberProjet::getData($this->id, $value->memberId,$value->memberPlace);
            if($cpt <= $modelActiveStep->numberByRound and $cpt >0 ){
                
                $value->orderMember = $order;
               
                $cpt -- ;
                $value->save(false);
            }else{
                $cpt = $modelActiveStep->numberByRound;
                $order++;
                $value->orderMember = $order;
                $value->save(false);
                $cpt -- ;
            }
        }
        return true ;
    }
    /**
     * Gets query for [[ProjetActiviteStructures]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetActiviteStructures()
    {
        return $this->hasMany(ProjetActiviteStructure::class, ['tontineId' => 'id']);
    }

    public function getMembersWithDataPayment()
    {
        // set classe 
        $classPayTontine = PayerTontine::className();
        $classPerson = Personne::className();
        $tablePayTontins =$classPayTontine::tableName();
        $tablePerson = $classPerson::tableName();
        // prepare query 
        $query = " SELECT $tablePerson.name, $tablePerson.first_name, $tablePerson.phone1, COUNT(*) AS countPay  ,SUM($tablePayTontins.amount) AS TotalAmount FROM $tablePayTontins, $tablePerson WHERE $tablePayTontins.tontineId = $this->id  AND $tablePerson.id = $tablePayTontins.memberId AND $tablePayTontins.status = 'SUCCESSFULL'   GROUP BY $tablePayTontins.memberId  ORDER BY $tablePerson.name, $tablePerson.first_name";
        return  \Yii::$app->db->createCommand($query)->queryAll();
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
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                       
                                                                                    ])->orderBy("createdAt DESC");
    }
    public function getPayerTontinesMemberNotUsedProduct($member)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'memberId'=>$member,
                                                                                        'statusProduct'=>1
                                                                                       
                                                                                    ])->orWhere( [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'memberId'=>$member,
                                                                                        'statusProduct'=>2
                                                                                       
                                                                                    ])->orderBy("createdAt ASC");
    }
    public function getPayerTontinesMemberUsedProduct($member)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'memberId'=>$member,
                                                                                        'statusProduct'=>2
                                                                                       
                                                                                    ])->orderBy("createdAt ASC");
    }
    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontinesCotisationPay()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1,
                                                                                        'is_pay'=>1
                                                                                    ])->orderBy("createdAt DESC");
    }
    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontinesPending()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_PENDING
                                                                                    ])->orderBy("createdAt DESC");
    }
    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontinesExpired()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_EXPIRED
                                                                                    ])->orderBy("createdAt DESC");
    }
    
    public function getPayerTontinesLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS
                                                                                    ])
                                                                                    ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                    ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                    ->orderBy("createdAt DESC");
    }
    
    public function getPayerTontinesSendBankOkLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'sendToBank'=>PayerTontine::PAYMENT_SEND_TO_BANK_OK,
                                                                                        'fromTontine'=>0
                                                                                    ])
                                                                                    ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                    ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                    ->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendBankOk()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'sendToBank'=>PayerTontine::PAYMENT_SEND_TO_BANK_OK,
                                                                                        'fromTontine'=>0
                                                                                    ])->orderBy("createdAt DESC");
    }
    
    public function getPayerTontinesSendBankNoLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'sendToBank'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'fromTontine'=>0,
                                                                                    ])
                                                                                    ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                    ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                    ->orderBy("createdAt  DESC");
    }
    public function getPayerTontinesSendBankNo()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'sendToBank'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'fromTontine'=>0,
                                                                                    ])->orderBy("createdAt DESC");
    }

    public function getPayerTontinesAll()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>0,
                                                                                    ])->orderBy("createdAt DESC");
    }


    /// Stats about cotisations
    
    public function getPayerTontinesSendReceiveOkLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_OK,
                                                                                        'fromTontine'=>1
                                                                                    ])
                                                                                    ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                    ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                    ->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendReceiveOk()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_OK,
                                                                                        'fromTontine'=>1
                                                                                    ])->orderBy("createdAt DESC");
    }
    
    public function getPayerTontinesSendReceiveNoLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'fromTontine'=>1
                                                                                    ])
                                                                                    ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                    ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                    ->orderBy("createdAt  DESC");
    }
    public function getPayerTontinesSendReceiveNo()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'fromTontine'=>1
                                                                                    ])->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendReceive()
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1
                                                                                    ])->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendReceiveStepNoPay($stepId)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'stepTontineId'=>$stepId
                                                                                    ])->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendReceiveStepMemberNoPay($stepId,$memberId)
    {
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'stepTontineId'=>$stepId,
                                                                                       // 'memberId'=>Yii::$app->user->id,
                                                                                        'memberReceiveTontineId'=>$memberId,
                                                                                        'memberPlace'=>$member->memberPlace
                                                                                    ])->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendReceiveStepMemberNoPayCurrent()
    {
        
        $lastStep = $this->getLastStepTontines()->one();
        $member = MemberProjet::getNextMember($this->id);
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
            [
                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                'fromTontine'=>1,
                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                'stepTontineId'=>$lastStep->id,
                'memberId'=>Yii::$app->user->id,
                'memberReceiveTontineId'=>$member->memberId,
                'memberPlace'=>$member->memberPlace
            ])->orWhere(
                [
                    'status'=>PayerTontine::PAYMENT_STATUS_PENDING,
                    'fromTontine'=>1,
                    'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                    'stepTontineId'=>$lastStep->id,
                    'memberId'=>Yii::$app->user->id,
                    'memberReceiveTontineId'=>$member->memberId,
                    'memberPlace'=>$member->memberPlace
                ])->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendReceiveStepMemberNoPayCurrentSuccess()
    {
        
        $lastStep = $this->getLastStepTontines()->one();
        $member = MemberProjet::getNextMember($this->id);
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'stepTontineId'=>$lastStep->id,
                                                                                       // 'memberId'=>Yii::$app->user->id,memberPlace
                                                                                        'memberReceiveTontineId'=>$member->memberId,
                                                                                        <?php

                                                                                        namespace app\modules\v1\modules\association\models;
                                                                                        
                                                                                        use app\components\DateManager;
                                                                                        use app\components\ImageManager;
                                                                                        use app\modules\v1\base\ActiveRecord;
                                                                                        use app\modules\v1\components\Filemanager;
                                                                                        use app\modules\v1\modules\account\models\Image;
                                                                                        use app\modules\v1\modules\epargne\models\DataBankOperator;
                                                                                        use app\modules\v1\modules\loans\models\TransactionDepositLoans;
                                                                                        use app\modules\v1\modules\member\models\Personne;
                                                                                        use app\modules\v1\modules\wallet\models\WalletTransaction;
                                                                                        use Yii;
                                                                                        
                                                                                        /**
                                                                                         * This is the model class for table "tontines".
                                                                                         *
                                                                                         * @property int $id
                                                                                         * @property int $associationId
                                                                                         * @property int|null $categoryId 
                                                                                         * @property string|null $linkCodeCash
                                                                                         * @property string|null $name
                                                                                         * @property string|null $image
                                                                                         * @property string|null $code
                                                                                         * @property string|null $description 
                                                                                         * @property string|null $totalAmount
                                                                                         * @property string|null $amountParrainSend
                                                                                         * @property string|null $amountParrainMin
                                                                                         * @property int|null $set_amount
                                                                                         * @property string|null $totalTarget
                                                                                         * @property int|null $status
                                                                                         * @property int|null $is_open
                                                                                         * @property int|null $allPeopleSee 
                                                                                         * @property int|null $commission
                                                                                         * @property int|null $is_tontine
                                                                                         * @property int|null $can_pay_other
                                                                                         * @property int|null $amountBreackTontine
                                                                                         * @property string|null $dateValidation
                                                                                         * @property string|null $dateClose
                                                                                         * @property int|null $expressLoansAmount 
                                                                                         * @property int|null $penalitiesLoansAmount
                                                                                         * @property int|null $amountLoans
                                                                                         * @property int|null $type 0=standard, 1=tontine, 2=loans, 3=deposit
                                                                                         * @property string $createdAt 
                                                                                         * @property string $dateExpired 
                                                                                         * @property string $updatedAt
                                                                                         * @property string|null $deletedAt
                                                                                         *
                                                                                         * @property Associations $association
                                                                                         * @property Personne[] $members
                                                                                         * @property PayerTontine[] $payerTontines
                                                                                         * @property MemberProjet[] $memberProjets
                                                                                         * @property Personne[] $personnes
                                                                                         * @property PayerReceiveTontine[] $payerReceiveTontines
                                                                                         * @property StepTontine[] $stepTontines
                                                                                         * @property ProjetActiviteStructure[] $projetActiviteStructures
                                                                                         * @property WantToPayReceiveTontine[] $wantToPayReceiveTontines
                                                                                         * @property Category $category
                                                                                         * @property TransactionDepositLoans[] $transactionDepositLoans
                                                                                         */
                                                                                        class Tontines extends ActiveRecord
                                                                                        {
                                                                                        
                                                                                            
                                                                                            const STATUS_PENDING=0;
                                                                                            const STATUS_VALIDATE=1;
                                                                                            const STATUS_CLOSE=2;
                                                                                            const STATUS_VISIBILITY_NO=0;
                                                                                            const STATUS_VISIBILITY_YES=1;
                                                                                            const TYPE_PROJET_STANDARD = 0;
                                                                                            const TYPE_PROJET_TONTINE = 1;
                                                                                            const TYPE_PROJET_LOANS = 2;
                                                                                            const TYPE_PROJET_DEPOSIT = 3;
                                                                                            const TYPE_PROJET_SALE = 5;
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
                                                                                                    [['associationId','name','description','totalAmount','totalTarget','categoryId'], 'required'],
                                                                                                    [['associationId', 'categoryId','totalAmount','totalTarget','amountBreackTontine', 'expressLoansAmount','penalitiesLoansAmount','amountLoans','amountParrainMin','amountParrainSend'], 'integer'],
                                                                                                    [['dateValidation','dateClose', 'createdAt','dateExpired', 'updatedAt', 'deletedAt'], 'safe'],
                                                                                                    [['linkCodeCash', 'name', 'code', 'description'], 'string', 'max' => 255],
                                                                                                    [['linkCodeCash'], 'unique'],
                                                                                                    ['visibility', 'in', 'range' => [self::STATUS_VISIBILITY_YES, self::STATUS_VISIBILITY_NO]],
                                                                                                    ['can_pay_other', 'in', 'range' => [self::STATUS_VISIBILITY_YES, self::STATUS_VISIBILITY_NO]],
                                                                                                    ['status', 'in', 'range' => [self::STATUS_CLOSE, self::STATUS_PENDING,self::STATUS_VALIDATE]],
                                                                                                    ['allPeopleSee', 'in', 'range' => [0, 1]],
                                                                                                    ['commission', 'in', 'range' => [0, 1]],
                                                                                                    ['type', 'in', 
                                                                                                            'range' => 
                                                                                                            [
                                                                                                                self::TYPE_PROJET_DEPOSIT, 
                                                                                                                self::TYPE_PROJET_LOANS,
                                                                                                                self::TYPE_PROJET_STANDARD,
                                                                                                                self::TYPE_PROJET_TONTINE,
                                                                                                                self::TYPE_PROJET_SALE
                                                                                                            ]
                                                                                                    ],
                                                                                                    ['is_open', 'in', 'range'  => [self::STATUS_VISIBILITY_YES, self::STATUS_VISIBILITY_NO]],
                                                                                                    ['is_tontine', 'in', 'range'  => [self::STATUS_VISIBILITY_YES, self::STATUS_VISIBILITY_NO]],
                                                                                                    ['status', 'in', 'range' => [self::STATUS_CLOSE, self::STATUS_PENDING,self::STATUS_VALIDATE]],
                                                                                                    ['allPeopleSee', 'in', 'range' => [0, 1]],
                                                                                                    ['commission', 'in', 'range' => [0, 1]],
                                                                                                    ['is_tontine', 'in', 'range' => [0, 1]],
                                                                                                    ['set_amount', 'in', 'range' => [0, 1]],
                                                                                                    [['associationId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['associationId' => 'id']],
                                                                                                    [['categoryId'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['categoryId' => 'id']], 
                                                                                                ];
                                                                                            }
                                                                                            public function fields() {
                                                                                        
                                                                                                $fields=parent::fields();
                                                                                                
                                                                                                unset(
                                                                                                    $fields['associationId'],
                                                                                                    $fields['totalAmount'],
                                                                                                    $fields['visibility'],
                                                                                                    $fields['status'],
                                                                                                    $fields['allPeopleSee'],
                                                                                                    $fields['totalTarget'],
                                                                                                    $fields['tontineId'],
                                                                                                    $fields['categoryId'],
                                                                                                    $fields['amountLoans'],
                                                                                                    $fields['amountParrainMin'],
                                                                                                    $fields['amountParrainSend'],
                                                                                                    $fields['penalitiesLoansAmount'],
                                                                                                    $fields['expressLoansAmount'],
                                                                                                    $fields['type'],
                                                                                                    $fields['image'],
                                                                                                    $fields['set_amount'],
                                                                                                );
                                                                                                return $fields +[
                                                                                                    'totalAmount'=>function ($model) {
                                                                                                        return (integer)$model->totalAmount;
                                                                                                    },
                                                                                                    'amountParraiSend'=>function ($model) {
                                                                                                        return (integer)$model->amountParrainSend;
                                                                                                    },
                                                                                                    'amountParrainMin'=>function ($model) {
                                                                                                        return (integer)$model->amountParrainMin;
                                                                                                    },
                                                                                                    'totalTarget'=>function ($model) {
                                                                                                        return (integer)$model->totalTarget;
                                                                                                    },
                                                                                                    'amountLoans'=>function ($model) {
                                                                                                        return (integer)$model->amountLoans;
                                                                                                    },
                                                                                                    'penalitiesLoansAmount'=>function ($model) {
                                                                                                        return (integer)$model->penalitiesLoansAmount;
                                                                                                    },
                                                                                                    'expressLoansAmount'=>function ($model) {
                                                                                                        return (integer)$model->expressLoansAmount;
                                                                                                    },
                                                                                                    'type'=>function ($model) {
                                                                                                        return (integer)$model->type;
                                                                                                    },
                                                                                                    'canSetAmount'=>function ($model) {
                                                                                                        return (integer)$model->set_amount;
                                                                                                    },
                                                                                                    'categorie'=>function ($model) {
                                                                                                        return $model->category;
                                                                                                    },
                                                                                                    'association'=>function ($model) {
                                                                                                        return $model->association;
                                                                                                    },
                                                                                                    'count_transaction'=>function ($model) {
                                                                                                        return $model->getPayerTontines()->count() ;
                                                                                                    },
                                                                                                    'count_transaction_pending'=>function ($model) {
                                                                                                        return $model->getPayerTontinesPending()->count() ;
                                                                                                    },
                                                                                                    'count_member'=>function ($model) {
                                                                                                        return $model->getMembers()->count() ;
                                                                                                    },
                                                                                                    'montant_total'=>function ($model) {
                                                                                                        return $model->getTotalTransactAmount() ;
                                                                                                    },
                                                                                                    'montant_total_momo'=>function ($model) {
                                                                                                        return $model->TotalTransactAmountProvider(PayerTontine::PROVIDER_MOMO) ;
                                                                                                    },
                                                                                                    'montant_total_om'=>function ($model) {
                                                                                                        return $model->TotalTransactAmountProvider(PayerTontine::PROVIDER_OM) ;
                                                                                                    },
                                                                                                    'statsCurrentGoldAmount'=>function ($model){
                                                                                                        if($model->type==Tontines::TYPE_PROJET_SALE){
                                                                                                            return $model->TotalAmountProviderCurrentGolds();
                                                                                                        }else{
                                                                                                            return null;
                                                                                                        }
                                                                                                    },
                                                                                                    'status'=>function ($model) {
                                                                                                        return $model->status ;
                                                                                                    },
                                                                                                    'visibility_montant_global'=>function ($model) {
                                                                                                        return $model->visibility ? $model->TotalTransactAmountProjet() : false ; 
                                                                                                    },
                                                                                                    'visibility_amount'=>function ($model) {
                                                                                                        return $model->visibility ? [
                                                                                                            'status'=>true,
                                                                                                            'amount'=>$model->TotalTransactAmountProjet()
                                                                                                        ] : [
                                                                                                            'status'=>false,
                                                                                                            'amount'=>null
                                                                                                        ] ;
                                                                                                    },
                                                                                                    'tontine_stats'=>function ($model) {
                                                                                                        if($model->is_tontine==1 ){
                                                                                                            //if(MemberProjet::memberExistValidate(Yii::$app->user->id,$model->id)!= null OR $model->associationId == Yii::$app->user->id){
                                                                                                                /*if(MemberProjet::ifMember(Yii::$app->user->id,$model->id)!= null OR $model->associationId == Yii::$app->user->id){
                                                                                                                    
                                                                                                                }*/
                                                                                                                return  [
                                                                                                                    'global'=>$model->totalTransactionCotisation(),
                                                                                                                    'current'=>$model->totalTransactionCotisationCurrent()
                                                                                                                ];
                                                                                                            //}
                                                                                                        }
                                                                                                        return null ;
                                                                                                    },
                                                                                                    'loans_stats'=>function ($model) {
                                                                                                        if($model->type==2 ){
                                                                                                            return  [
                                                                                                                'global'=>$model->totalTransactionLoans(),
                                                                                                                'current'=>$model->totalTransactionLoansCurrent()
                                                                                                            ];
                                                                                                        }
                                                                                                        return null ;
                                                                                                    },
                                                                                                    'validate_clause_cotisation'=>function ($model) {
                                                                                                        if($model->is_tontine==1){
                                                                                                            $member = MemberProjet::memberExistValidate(Yii::$app->user->id,$model->id);
                                                                                                            if($member != null){
                                                                                                                return $member->clause === 1 ? true : false ;
                                                                                                            }
                                                                                                        }
                                                                                                        return null ;
                                                                                                    },
                                                                                                    'count_note_activity'=>function ($model) {
                                                                                                        return $model->countNoteActivities() ;
                                                                                                    },
                                                                                                    'count_activity'=>function ($model) {
                                                                                                        return $model->getProjets()->count() ;
                                                                                                    },
                                                                                                    'allPeopleSee'=>function ($model) {
                                                                                                        return $model->allPeopleSee ;
                                                                                                    },
                                                                                                    'image' => function ($model) {
                                                                                                        return $model->getImages() ;
                                                                                                    },
                                                                                                    
                                                                                                    'Url' =>function(){
                                                                                                        return [
                                                                                                            'Base'=> Yii::getAlias('@PathFilesOutSend'),
                                                                                                            'PartialPost' =>Yii::getAlias('@PathPost')
                                                                                                        ] ;
                                                                                                    }
                                                                                                ];
                                                                                            }
                                                                                            
                                                                                            /**
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getDocumentTontines($tag=1)
                                                                                            {
                                                                                                return $this->hasMany(DocumentTontine::className(), ['tontineId' => 'id']);
                                                                                            }
                                                                                            public function getImages($tag=1)
                                                                                            {
                                                                                                $docs= $this->getDocumentTontines()->all();
                                                                                                $imagesAll=[];
                                                                                                foreach ($docs as $value) {
                                                                                                    $imagesAll[]=ImageManager::ImagesFormatModel($value,$value->file);
                                                                                                }
                                                                                                return $imagesAll;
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
                                                                                            }  /**
                                                                                            * Gets query for [[Association]].
                                                                                            *
                                                                                            * @return \yii\db\ActiveQuery
                                                                                            */
                                                                                           public function getAssociationUser()
                                                                                           {
                                                                                               return $this->hasOne(Associations::class, ['id' => 'associationId'])->one();
                                                                                           }
                                                                                            /**
                                                                                            * Gets query for [[Category]].
                                                                                            *
                                                                                            * @return \yii\db\ActiveQuery
                                                                                            */
                                                                                        
                                                                                            public function getCategory()
                                                                                            { 
                                                                                                return $this->hasOne(Category::class, ['id' => 'categoryId']);
                                                                                            }
                                                                                            /**
                                                                                             * Gets query for [[Members]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getMembers()
                                                                                            {
                                                                                                return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('payer_tontine', ['tontineId' => 'id'],function($query) {
                                                                                                                                                                                                $query->andOnCondition(['status' =>PayerTontine::PAYMENT_STATUS_SUCCESS]);
                                                                                                                                                                                            })->orderBy("name, first_name ASC");
                                                                                            }
                                                                                            
                                                                                        
                                                                                            /**
                                                                                             * Gets query for [[MemberProjets]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getMemberProjets()
                                                                                            {
                                                                                                return $this->hasMany(MemberProjet::class, ['projetId' => 'id'])->where(['status'=>1])->orderBy("orderMember ASC");
                                                                                            }
                                                                                            /**
                                                                                             * Gets query for [[MemberProjets]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getMemberProjetsDesable()
                                                                                            {
                                                                                                return $this->hasMany(MemberProjet::class, ['projetId' => 'id'])->where(['status'=>0])->orderBy("orderMember ASC");
                                                                                            }
                                                                                              /**
                                                                                             * Gets query for [[PayerReceiveTonines]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getPayerReceiveTontines()
                                                                                            {
                                                                                                return $this->hasMany(PayerReceiveTontine::class, ['tontineId' => 'id'])->where(
                                                                                                    [
                                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                    ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            /**
                                                                                             * Gets query for [[Members]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getPersonnes()
                                                                                            {
                                                                                                return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('member_projet', ['projetId' => 'id'],function($query) {
                                                                                                                                                                                                                $query->andOnCondition(['status' =>1]);
                                                                                                                                                                                                            })->orderBy("name ASC");
                                                                                            }
                                                                                        
                                                                                        
                                                                                            /**
                                                                                             * Gets query for [[TransactionDepositLoans]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getTransactionDepositLoans()
                                                                                            {
                                                                                                return $this->hasMany(TransactionDepositLoans::class, ['projectId' => 'id'])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getTransactionDepositLoansLimitDate($date_start_recent, $date_end_recent)
                                                                                            {
                                                                                                return $this->hasMany(TransactionDepositLoans::class, ['projectId' => 'id'])->where(
                                                                                                                                                                                    [
                                                                                                                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_PENDING,
                                                                                                                                                                                       
                                                                                                                                                                                    ])
                                                                                                                                                                            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                                                                                                            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                                                                                                            ->orderBy("createdAt  DESC");
                                                                                            }
                                                                                        
                                                                                            /**
                                                                                            * Gets query for [[TransactionDepositLoans]].
                                                                                            *
                                                                                            * @return \yii\db\ActiveQuery
                                                                                            */
                                                                                           public function getTransactionDepositLoansSuccess()
                                                                                           {
                                                                                               return $this->hasMany(TransactionDepositLoans::class, ['projectId' => 'id'])->where(
                                                                                                   [
                                                                                                       //'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                       'statusloans'=>1
                                                                                                   ])->orderBy("createdAt DESC");;;
                                                                                           }
                                                                                            /**
                                                                                             * Gets query for [[TransactionDepositLoans]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getTransactionDepositLoansPending()
                                                                                            {
                                                                                                return $this->hasMany(TransactionDepositLoans::class, ['projectId' => 'id'])->where(
                                                                                                    [
                                                                                                        //'status'=>PayerTontine::PAYMENT_STATUS_PENDING,
                                                                                                        'statusloans'=>0
                                                                                                    ])->orderBy("createdAt DESC");;
                                                                                            }
                                                                                        
                                                                                            /**
                                                                                             * Gets query for [[WalletTransactions]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getWalletTransactions()
                                                                                            {
                                                                                                return $this->hasMany(WalletTransaction::class, ['tontineId' => 'id']);
                                                                                            }
                                                                                        
                                                                                            
                                                                                        
                                                                                            public function setProgrammationOrderReceiveTontine(){
                                                                                                $memberTontines = $this->memberProjets;
                                                                                                $modelActiveStep = StepTontine::getEndModel($this->id);
                                                                                                $order = 1 ; 
                                                                                                $cpt = $modelActiveStep->numberByRound;
                                                                                                
                                                                                                foreach($memberTontines as $value){
                                                                                                    //$modelmemberTontine = MemberProjet::getData($this->id, $value->memberId,$value->memberPlace);
                                                                                                    if($cpt <= $modelActiveStep->numberByRound and $cpt >0 ){
                                                                                                        
                                                                                                        $value->orderMember = $order;
                                                                                                       
                                                                                                        $cpt -- ;
                                                                                                        $value->save(false);
                                                                                                    }else{
                                                                                                        $cpt = $modelActiveStep->numberByRound;
                                                                                                        $order++;
                                                                                                        $value->orderMember = $order;
                                                                                                        $value->save(false);
                                                                                                        $cpt -- ;
                                                                                                    }
                                                                                                }
                                                                                                return true ;
                                                                                            }
                                                                                            /**
                                                                                             * Gets query for [[ProjetActiviteStructures]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getProjetActiviteStructures()
                                                                                            {
                                                                                                return $this->hasMany(ProjetActiviteStructure::class, ['tontineId' => 'id']);
                                                                                            }
                                                                                        
                                                                                            public function getMembersWithDataPayment()
                                                                                            {
                                                                                                // set classe 
                                                                                                $classPayTontine = PayerTontine::className();
                                                                                                $classPerson = Personne::className();
                                                                                                $tablePayTontins =$classPayTontine::tableName();
                                                                                                $tablePerson = $classPerson::tableName();
                                                                                                // prepare query 
                                                                                                $query = " SELECT $tablePerson.name, $tablePerson.first_name, $tablePerson.phone1, COUNT(*) AS countPay  ,SUM($tablePayTontins.amount) AS TotalAmount FROM $tablePayTontins, $tablePerson WHERE $tablePayTontins.tontineId = $this->id  AND $tablePerson.id = $tablePayTontins.memberId AND $tablePayTontins.status = 'SUCCESSFULL'   GROUP BY $tablePayTontins.memberId  ORDER BY $tablePerson.name, $tablePerson.first_name";
                                                                                                return  \Yii::$app->db->createCommand($query)->queryAll();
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
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                               
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesMemberNotUsedProduct($member)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'memberId'=>$member,
                                                                                                                                                                                'statusProduct'=>1
                                                                                                                                                                               
                                                                                                                                                                            ])->orWhere( [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'memberId'=>$member,
                                                                                                                                                                                'statusProduct'=>2
                                                                                                                                                                               
                                                                                                                                                                            ])->orderBy("createdAt ASC");
                                                                                            }
                                                                                            public function getPayerTontinesMemberUsedProduct($member)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'memberId'=>$member,
                                                                                                                                                                                'statusProduct'=>2
                                                                                                                                                                               
                                                                                                                                                                            ])->orderBy("createdAt ASC");
                                                                                            }
                                                                                            /**
                                                                                             * Gets query for [[PayerTontines]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getPayerTontinesCotisationPay()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'fromTontine'=>1,
                                                                                                                                                                                'is_pay'=>1
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            /**
                                                                                             * Gets query for [[PayerTontines]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getPayerTontinesPending()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_PENDING
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            /**
                                                                                             * Gets query for [[PayerTontines]].
                                                                                             *
                                                                                             * @return \yii\db\ActiveQuery
                                                                                             */
                                                                                            public function getPayerTontinesExpired()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_EXPIRED
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            
                                                                                            public function getPayerTontinesLimitDate($date_start_recent, $date_end_recent)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS
                                                                                                                                                                            ])
                                                                                                                                                                            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                                                                                                            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                                                                                                            ->orderBy("createdAt DESC");
                                                                                            }
                                                                                            
                                                                                            public function getPayerTontinesSendBankOkLimitDate($date_start_recent, $date_end_recent)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'sendToBank'=>PayerTontine::PAYMENT_SEND_TO_BANK_OK,
                                                                                                                                                                                'fromTontine'=>0
                                                                                                                                                                            ])
                                                                                                                                                                            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                                                                                                            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                                                                                                            ->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendBankOk()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'sendToBank'=>PayerTontine::PAYMENT_SEND_TO_BANK_OK,
                                                                                                                                                                                'fromTontine'=>0
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            
                                                                                            public function getPayerTontinesSendBankNoLimitDate($date_start_recent, $date_end_recent)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'sendToBank'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'fromTontine'=>0,
                                                                                                                                                                            ])
                                                                                                                                                                            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                                                                                                            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                                                                                                            ->orderBy("createdAt  DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendBankNo()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'sendToBank'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'fromTontine'=>0,
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                        
                                                                                            public function getPayerTontinesAll()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'fromTontine'=>0,
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                        
                                                                                        
                                                                                            /// Stats about cotisations
                                                                                            
                                                                                            public function getPayerTontinesSendReceiveOkLimitDate($date_start_recent, $date_end_recent)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_OK,
                                                                                                                                                                                'fromTontine'=>1
                                                                                                                                                                            ])
                                                                                                                                                                            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                                                                                                            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                                                                                                            ->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveOk()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_OK,
                                                                                                                                                                                'fromTontine'=>1
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            
                                                                                            public function getPayerTontinesSendReceiveNoLimitDate($date_start_recent, $date_end_recent)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'fromTontine'=>1
                                                                                                                                                                            ])
                                                                                                                                                                            ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                                                                                                            ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                                                                                                            ->orderBy("createdAt  DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveNo()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'fromTontine'=>1
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceive()
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'fromTontine'=>1
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveStepNoPay($stepId)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'fromTontine'=>1,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'stepTontineId'=>$stepId
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveStepMemberNoPay($stepId,$memberId)
                                                                                            {
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'fromTontine'=>1,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'stepTontineId'=>$stepId,
                                                                                                                                                                               // 'memberId'=>Yii::$app->user->id,
                                                                                                                                                                                'memberReceiveTontineId'=>$memberId
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveStepMemberNoPayCurrent()
                                                                                            {
                                                                                                
                                                                                                $lastStep = $this->getLastStepTontines()->one();
                                                                                                $member = MemberProjet::getNextMember($this->id);
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                    [
                                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                        'fromTontine'=>1,
                                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                        'stepTontineId'=>$lastStep->id,
                                                                                                        'memberId'=>Yii::$app->user->id,
                                                                                                        'memberReceiveTontineId'=>$member->memberId,
                                                                                                        'memberPlace'=>$member->memberPlace
                                                                                                    ])->orWhere(
                                                                                                        [
                                                                                                            'status'=>PayerTontine::PAYMENT_STATUS_PENDING,
                                                                                                            'fromTontine'=>1,
                                                                                                            'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                            'stepTontineId'=>$lastStep->id,
                                                                                                            'memberId'=>Yii::$app->user->id,
                                                                                                            'memberReceiveTontineId'=>$member->memberId,
                                                                                                            'memberPlace'=>$member->memberPlace
                                                                                                        ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveStepMemberNoPayCurrentSuccess()
                                                                                            {
                                                                                                
                                                                                                $lastStep = $this->getLastStepTontines()->one();
                                                                                                $member = MemberProjet::getNextMember($this->id);
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'fromTontine'=>1,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'stepTontineId'=>$lastStep->id,
                                                                                                                                                                               // 'memberId'=>Yii::$app->user->id,memberPlace
                                                                                                                                                                                'memberReceiveTontineId'=>$member->memberId,
                                                                                                                                                                                'memberPlace'=>$member->memberPlace
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveStepMemberNoPayCurrentParam($lastStep,$member,$memberPlace=1)
                                                                                            {
                                                                                                
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'fromTontine'=>1,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'stepTontineId'=>$lastStep,
                                                                                                                                                                                'memberId'=>Yii::$app->user->id,
                                                                                                                                                                                'memberReceiveTontineId'=>$member,
                                                                                                                                                                                'memberPlace'=>$memberPlace
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveStepAllNoPayCurrentParam($lastStep,$member,$memberPlace=1)
                                                                                            {
                                                                                                
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                                                                                                'fromTontine'=>1,
                                                                                                                                                                                'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                                                                                                                'stepTontineId'=>$lastStep,
                                                                                                                                                                                'memberReceiveTontineId'=>$member,
                                                                                                                                                                                'memberPlace'=>$memberPlace
                                                                                                                                                                            ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                        
                                                                                            public function getPayerTontinesSendReceiveStepOneMember()
                                                                                            {
                                                                                                //can add filter member contributed for memberId received
                                                                                                if(isset($_GET['stepId']) and isset($_GET['memberId']) and isset($_GET['memberPlace'])){
                                                                                                    $stepId = $_GET['stepId'];
                                                                                                    $memberId = $_GET['memberId'];
                                                                                                    $memberPlace = $_GET['memberPlace'];
                                                                                                    return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                        [
                                                                                                            'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                            'fromTontine'=>1,
                                                                                                            'stepTontineId'=>$stepId,
                                                                                                            'memberReceiveTontineId'=>$memberId,
                                                                                                            'memberPlace'=>$memberPlace
                                                                                                        ])->orderBy("createdAt DESC");
                                                                                                }
                                                                                                return null;
                                                                                            }
                                                                                            public function getPayerTontinesSendReceiveStepOneMemberParam($stepId,$memberId,$memberPlace)
                                                                                            {
                                                                                                $member = MemberProjet::getNextMember($this->id);
                                                                                        
                                                                                                return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                                        [
                                                                                                            'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                                            'fromTontine'=>1,
                                                                                                            'stepTontineId'=>$stepId,
                                                                                                            'memberReceiveTontineId'=>$member->memberId,
                                                                                                            'memberId'=>$memberId,
                                                                                                            'memberPlace'=>$memberPlace
                                                                                                        ])->orderBy("createdAt DESC");
                                                                                            }
                                                                                            public function getProjets()
                                                                                            {
                                                                                                return $this->hasMany(ProjetActiviteStructure::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>1,
                                                                                                                                                                            ])->orderBy("name ASC");
                                                                                            }
                                                                                            public function getProjetsPending()
                                                                                            {
                                                                                                return $this->hasMany(ProjetActiviteStructure::class, ['tontineId' => 'id'])->where(
                                                                                                                                                                            [
                                                                                                                                                                                'status'=>0,
                                                                                                                                                                            ])->orderBy("name ASC");
                                                                                            }
                                                                                            /**
                                                                                            * Gets query for [[StepTontines]].
                                                                                            *
                                                                                            * @return \yii\db\ActiveQuery
                                                                                            */
                                                                                           public function getStepTontines()
                                                                                           {
                                                                                               return $this->hasMany(StepTontine::class, ['tontineId' => 'id'])->orderBy("name DESC");;
                                                                                           }
                                                                                           /**
                                                                                           * Gets query for [[StepTontines]].
                                                                                           *
                                                                                           * @return \yii\db\ActiveQuery
                                                                                           */
                                                                                          public function getLastStepTontines()
                                                                                          {
                                                                                              return $this->hasMany(StepTontine::class, ['tontineId' => 'id'])->where(['status'=>1])->limit(1);;
                                                                                          }
                                                                                          /**
                                                                                           * Gets query for [[WantToPayReceiveTontines]].
                                                                                           *
                                                                                           * @return \yii\db\ActiveQuery
                                                                                           */
                                                                                          public function getWantToPayReceiveTontines()
                                                                                          {
                                                                                              return $this->hasMany(WantToPayReceiveTontine::class, ['tontineId' => 'id']);
                                                                                          }
                                                                                          /**
                                                                                           * Gets query for [[WantToPayReceiveTontines]].
                                                                                           *
                                                                                           * @return \yii\db\ActiveQuery
                                                                                           */
                                                                                          public function getWantToPayReceiveTontinesPending()
                                                                                          {
                                                                                              return $this->hasMany(WantToPayReceiveTontine::class, ['tontineId' => 'id'])->where(['status'=>0])->orderBy('createdAt DESC');
                                                                                          }
                                                                                          /**
                                                                                           * Gets query for [[WantToPayReceiveTontines]].
                                                                                           *
                                                                                           * @return \yii\db\ActiveQuery
                                                                                           */
                                                                                          public function getWantToPayReceiveTontinesValidate()
                                                                                          {
                                                                                              return $this->hasMany(WantToPayReceiveTontine::class, ['tontineId' => 'id'])->where(['status'=>1])->orderBy('createdAt DESC');
                                                                                          }
                                                                                            public function countNoteActivities()
                                                                                            {
                                                                                                $activities = $this->getProjets()->all();
                                                                                                $count = 0 ;
                                                                                                if($activities != null){
                                                                                                    foreach($activities as $value){
                                                                                                        $count = $count + $value->getNotationProjetActivities()->count();
                                                                                                    }
                                                                                        
                                                                                                }
                                                                                                return $count ;
                                                                                            }
                                                                                        
                                                                                            static function findById($id){
                                                                                                return self::findOne(['id'=>$id]);
                                                                                            }
                                                                                        
                                                                                            public function getTotalTransactAmount(){
                                                                                                $totalAmount = 0 ;
                                                                                                
                                                                                                $models = $this->getPayerTontines()->all();
                                                                                                foreach ($models as $value){
                                                                                                    if($value->memberId == Yii::$app->user->id){
                                                                                                        
                                                                                                        if(self::TYPE_PROJET_LOANS == $this->type){
                                                                                                            $totalAmount = $totalAmount + $value->amountLoans;
                                                                                                        }elseif(self::TYPE_PROJET_SALE == $this->type AND $this->commission == 0){
                                                                                                            $totalAmount = $totalAmount + $value->amount + $value->commission;
                                                                                                        }else{
                                                                                                            $totalAmount = $totalAmount + $value->amount;
                                                                                                        }
                                                                                                            
                                                                                                    }elseif(!Yii::$app->user->isGuest){
                                                                                                        if(Yii::$app->user->identity->role != 'member'){
                                                                                                                $totalAmount = $totalAmount + $value->amount;
                                                                                                        }
                                                                                                    }
                                                                                                }
                                                                                                return $totalAmount;
                                                                                            }
                                                                                        
                                                                                            public function totalTransactions(){
                                                                                                $totalTransactions= 0 ;
                                                                                                $providerOM = 0;
                                                                                                $providerMOMO = 0;
                                                                                                $models = $this->getPayerTontines()->all();
                                                                                                foreach ($models as $value){
                                                                                                    if($value->provider == PayerTontine::PROVIDER_MOMO){
                                                                                                        $providerMOMO++;
                                                                                                    }else if($value->provider == PayerTontine::PROVIDER_OM){
                                                                                                        $providerOM++;
                                                                                                    }
                                                                                                }
                                                                                                return  ['Total'=>$providerOM + $providerMOMO, 'OM'=>$providerOM, 'MOMO'=>$providerMOMO];
                                                                                            }
                                                                                        
                                                                                            public function TotalTransactionsProvider($provider){
                                                                                                $totalTransactions = 0 ;
                                                                                                $models = $this->getPayerTontines()->all();
                                                                                                foreach ($models as $value)
                                                                                                {
                                                                                                    if($value->provider == $provider){
                                                                                                        $totalTransactions++;
                                                                                                    }
                                                                                                }
                                                                                                return $totalTransactions;
                                                                                            }
                                                                                            public function TotalAmountProviderCurrentGolds(){
                                                                                                $models = $this->getPayerTontinesMemberNotUsedProduct(Yii::$app->user->id)->all();
                                                                                                $amountMOMO =0 ;
                                                                                                $amountOM =0 ;
                                                                                                $gold=true;
                                                                                                foreach ($models as $value)
                                                                                                {
                                                                                                    if($value->gold == 0){
                                                                                                        if($value->provider == PayerTontine::PROVIDER_MOMO){
                                                                                                            $amountMOMO = $amountMOMO + $value->amount;
                                                                                                        }else if($value->provider == PayerTontine::PROVIDER_OM){
                                                                                                            $amountOM = $amountOM + $value->amount;
                                                                                                        } 
                                                                                                    }elseif($gold){
                                                                                                        if($value->provider == PayerTontine::PROVIDER_MOMO){
                                                                                                            $amountMOMO = $amountMOMO + $value->amount;
                                                                                                        }else if($value->provider == PayerTontine::PROVIDER_OM){
                                                                                                            $amountOM = $amountOM + $value->amount;
                                                                                                        } 
                                                                                                        $gold= false;
                                                                                                    }
                                                                                                }
                                                                                                return  ['Total'=>$amountOM + $amountMOMO, 'OM'=>$amountOM, 'MOMO'=>$amountMOMO];
                                                                                            }
                                                                                        
                                                                                            public function TotalTransactAmountProjet(){
                                                                                                $totalAmount = 0 ;
                                                                                                
                                                                                                $models = $this->getPayerTontines()->all();
                                                                                                foreach ($models as $value){
                                                                                                    $totalAmount = $totalAmount + $value->amount;
                                                                                                }
                                                                                                return $totalAmount;
                                                                                            }
                                                                                        
                                                                                            public function TotalTransactAmountNoSendBank(){
                                                                                                $totalAmount = 0 ;
                                                                                                
                                                                                                $models = $this->getPayerTontinesSendBankNo()->all();
                                                                                                foreach ($models as $value){
                                                                                                    $totalAmount = $totalAmount + $value->amount;
                                                                                                }
                                                                                                return $totalAmount;
                                                                                            }
                                                                                            public function TotalTransactAmountSendBankOk(){
                                                                                                $totalAmount = 0 ;
                                                                                                
                                                                                                $models = $this->getPayerTontinesSendBankOk()->all();
                                                                                                foreach ($models as $value){
                                                                                                    $totalAmount = $totalAmount + $value->amount;
                                                                                                }
                                                                                                return $totalAmount;
                                                                                            }
                                                                                        
                                                                                            public function TotalTransactAmountProvider($provider){
                                                                                                $totalAmount = 0 ;
                                                                                                $models = $this->getPayerTontines()->all();
                                                                                                foreach ($models as $value)
                                                                                                {
                                                                                                    if($value->memberId == Yii::$app->user->id){
                                                                                                        if($value->provider == $provider){
                                                                                                               
                                                                                                            if(self::TYPE_PROJET_LOANS == $this->type){
                                                                                                                $totalAmount = $totalAmount + $value->amountLoans;
                                                                                                            }elseif(self::TYPE_PROJET_SALE == $this->type AND $this->commission == 0){
                                                                                                                // set good amount after pay with commission
                                                                                                                $totalAmount = $totalAmount + $value->amount + $value->commission;
                                                                                                            }else{
                                                                                                                $totalAmount = $totalAmount + $value->amount;
                                                                                                            }
                                                                                                        }
                                                                                                    }elseif(!Yii::$app->user->isGuest){
                                                                                                        if(Yii::$app->user->identity->role != 'member'){
                                                                                                            if($value->provider == $provider){
                                                                                                                $totalAmount = $totalAmount + $value->amount;
                                                                                                            }
                                                                                                        }
                                                                                                    }
                                                                                                }
                                                                                                return $totalAmount;
                                                                                            }
                                                                                            public function totalTransactionCotisation(){
                                                                                                $amountSendToReceive = 0;
                                                                                                $amountAvaible = 0;
                                                                                                $providerMOMO = 0;
                                                                                                $providerOM = 0;
                                                                                                $providerOMTransaction = 0;
                                                                                                $providerMOMOTransaction = 0;
                                                                                                $models = $this->getPayerTontinesSendReceive()->all();
                                                                                                foreach ($models as $value){
                                                                                                    if($value->is_pay == 1){
                                                                                                        $amountSendToReceive = $amountSendToReceive + $value->amount;
                                                                                                    }else{
                                                                                                        $amountAvaible = $amountAvaible + $value->amount;
                                                                                                    }
                                                                                                    if($value->provider == PayerTontine::PROVIDER_MOMO){
                                                                                                        $providerMOMO = $providerMOMO + $value->amount;
                                                                                                        $providerMOMOTransaction++;
                                                                                                    }else if($value->provider == PayerTontine::PROVIDER_OM){
                                                                                                        $providerOM = $providerOM + $value->amount;
                                                                                                        $providerMOMOTransaction++;
                                                                                                    }
                                                                                                }
                                                                                                return  [
                                                                                                            
                                                                                                    'OMGlobal'=> [
                                                                                                        'amount'=>$providerOM,
                                                                                                        'transaction'=>$providerOMTransaction
                                                                                                    ],
                                                                                                    'MOMOGlobal'=> [
                                                                                                        'amount'=>$providerMOMO,
                                                                                                        'transaction'=>$providerMOMOTransaction
                                                                                                    ],
                                                                                                    'amountAvailable'=>$amountAvaible, 
                                                                                                    'amountSendToReceive'=>$amountSendToReceive
                                                                                                ];
                                                                                            }
                                                                                            public function totalTransactionCotisationCurrent(){
                                                                                                $amountAvaible = 0;
                                                                                                $amountAvaibleGlobal = 0;
                                                                                                $lastStep = $this->getLastStepTontines()->one();
                                                                                                //$member = MemberProjet::getNextMember($this->id);
                                                                                                $memberRecieve= MemberProjet::getNextMemberCanReceive($this->id,0);
                                                                                                $countMember = $this->getMemberProjets()->count();
                                                                                        
                                                                                                if($memberRecieve == null OR $lastStep == null){
                                                                                                    return  [
                                                                                                        
                                                                                                    'OMGlobal'=> [
                                                                                                        'amount'=>0,
                                                                                                        'transaction'=>0
                                                                                                    ],
                                                                                                    'MOMOGlobal'=> [
                                                                                                        'amount'=>0,
                                                                                                        'transaction'=>0
                                                                                                    ],
                                                                                                        'amountAvailable'=>0, 
                                                                                                        'reste'=> 0,
                                                                                                        'amountAvailableGlobal'=>0,
                                                                                                        'nextReceiveMember'=>null,
                                                                                                        'step'=>null,
                                                                                                        'countMember'=>$countMember
                                                                                                    ];
                                                                                                }
                                                                                                $models = $this->getPayerTontinesSendReceiveStepMemberNoPayCurrentParam($lastStep->id,$memberRecieve['member']->id,$memberRecieve['memberPlace'])->all();
                                                                                                
                                                                                                foreach ($models as $value){
                                                                                                    $amountAvaible = $amountAvaible + $value->amount;
                                                                                                    
                                                                                                }
                                                                                                $providerMOMO = 0 ;
                                                                                                $providerMOMOTransaction = 0 ;
                                                                                                $providerOMTransaction = 0;
                                                                                                $providerOM = 0;
                                                                                                $modelsAll = $this->getPayerTontinesSendReceiveStepAllNoPayCurrentParam($lastStep->id,$memberRecieve['member']->id,$memberRecieve['memberPlace'])->all();
                                                                                                foreach ($modelsAll as $value){
                                                                                                    $amountAvaibleGlobal = $amountAvaibleGlobal + $value->amount;
                                                                                                    if($value->provider == PayerTontine::PROVIDER_MOMO){
                                                                                                        $providerMOMO = $providerMOMO + $value->amount;
                                                                                                        $providerMOMOTransaction++ ;
                                                                                                    }else if($value->provider == PayerTontine::PROVIDER_OM){
                                                                                                        $providerOM = $providerOM + $value->amount;
                                                                                                        $providerOMTransaction++;
                                                                                                    }
                                                                                                    
                                                                                                }
                                                                                                return  [
                                                                                                    'OMGlobal'=> [
                                                                                                        'amount'=>$providerOM,
                                                                                                        'transaction'=>$providerOMTransaction
                                                                                                    ],
                                                                                                    'MOMOGlobal'=> [
                                                                                                        'amount'=>$providerMOMO,
                                                                                                        'transaction'=>$providerMOMOTransaction
                                                                                                    ],
                                                                                                    'amountAvailable'=>$amountAvaible, 
                                                                                                    'amountAvailableGlobal'=>$amountAvaibleGlobal, 
                                                                                                    'reste'=> $this->totalAmount - $amountAvaible,
                                                                                                    'nextReceiveMember'=> $memberRecieve['member'],
                                                                                                    'dataBank'=> $memberRecieve['dataBank'],
                                                                                                    'OrderMember'=> $memberRecieve['order'],
                                                                                                    'memberPlace'=> $memberRecieve['memberPlace'],
                                                                                                    'step'=>$lastStep,
                                                                                                    'countMember'=>$countMember
                                                                                                ];
                                                                                            }
                                                                                        
                                                                                        
                                                                                            //// ABOUT LOANS 
                                                                                            
                                                                                            public function totalTransactionLoans(){
                                                                                                $amountAvaible = 0;
                                                                                                $providerMOMO = 0;
                                                                                                $providerOM = 0;
                                                                                                $providerOMTransaction = 0;
                                                                                                $providerMOMOTransaction = 0;
                                                                                                $commission = 0 ; 
                                                                                                $models = $this->getTransactionDepositLoans()->all();
                                                                                                foreach ($models as $value){
                                                                                                    $amountAvaible = $amountAvaible + $value->amount;
                                                                                                    if($value->amount > $this->amountLoans){
                                                                                                        $commission = $commission + ($value->amount - $this->amountLoans); 
                                                                                                    }
                                                                                                       
                                                                                                    if($value->provider == PayerTontine::PROVIDER_MOMO){
                                                                                                        $providerMOMO = $providerMOMO + $value->amount;
                                                                                                        $providerMOMOTransaction++;
                                                                                                    }else if($value->provider == PayerTontine::PROVIDER_OM){
                                                                                                        $providerOM = $providerOM + $value->amount;
                                                                                                        $providerMOMOTransaction++;
                                                                                                    }
                                                                                                }
                                                                                                return  [
                                                                                                            
                                                                                                    'OMGlobal'=> [
                                                                                                        'amount'=>$providerOM,
                                                                                                        'transaction'=>$providerOMTransaction
                                                                                                    ],
                                                                                                    'MOMOGlobal'=> [
                                                                                                        'amount'=>$providerMOMO,
                                                                                                        'transaction'=>$providerMOMOTransaction
                                                                                                    ],
                                                                                                    'amountAvailable'=>$amountAvaible,
                                                                                                    'commission'=>$commission
                                                                                                ];
                                                                                            }
                                                                                        
                                                                                            public function totalTransactionLoansCurrent(){
                                                                                                $amountAvaibleGlobal = 0;
                                                                                                $providerMOMO = 0 ;
                                                                                                $providerMOMOTransaction = 0 ;
                                                                                                $providerOMTransaction = 0;
                                                                                                $providerOM = 0;
                                                                                                $commission = 0 ; 
                                                                                                $modelsDepositLoans = $this->getTransactionDepositLoans()->all();
                                                                                        
                                                                                                foreach ($modelsDepositLoans as $valueDepositLoans){
                                                                                                    
                                                                                                    $stats = $valueDepositLoans->getStatsLoansDeposit();
                                                                                                    if(isset($stats['Amounts'])){
                                                                                                        $amountAvaibleGlobal = $amountAvaibleGlobal + $stats['Amounts']['TotalAmount'];
                                                                                                        $providerMOMO = $providerMOMO + $stats['Amounts']['AmountMOMO'] ;
                                                                                                        $providerMOMOTransaction = $providerMOMOTransaction + $stats['Transactions']['TransactionsMOMO'] ;
                                                                                                        $providerOMTransaction = $providerOMTransaction + $stats['Transactions']['TransactionsOM'];
                                                                                                        $providerOM = $providerOM + $stats['Amounts']['AmountOM'];
                                                                                                        if($stats['Amounts']['TotalAmount'] > $this->amountLoans){
                                                                                                            $commission = $commission + ($stats['Amounts']['TotalAmount'] - $this->amountLoans);
                                                                                                        }
                                                                                                    }
                                                                                        
                                                                                                }
                                                                                                return  [
                                                                                                    'OMGlobal'=> [
                                                                                                        'amount'=>$providerOM,
                                                                                                        'transaction'=>$providerOMTransaction
                                                                                                    ],
                                                                                                    'MOMOGlobal'=> [
                                                                                                        'amount'=>$providerMOMO,
                                                                                                        'transaction'=>$providerMOMOTransaction
                                                                                                    ],
                                                                                                    'amountAvailableGlobal'=>$amountAvaibleGlobal, 
                                                                                                    'commission'=> $commission
                                                                                                ];
                                                                                            }
                                                                                            public function totalAmountMemberCotisationCurrent($member,$memberPlace=1){
                                                                                                $amountAvaible = 0;
                                                                                                $amountAvaibleSendPay = 0;
                                                                                                $lastStep = $this->getLastStepTontines()->one();
                                                                                                if($lastStep != null){
                                                                                                    $models = $this->getPayerTontinesSendReceiveStepOneMemberParam($lastStep->id,$member,$memberPlace)->all();
                                                                                                    foreach ($models as $value){
                                                                                                        if($value->is_pay ==PayerTontine::PAYMENT_SEND_TO_BANK_OK){
                                                                                                            $amountAvaibleSendPay = $amountAvaibleSendPay + $value->amount;
                                                                                                        }else{
                                                                                                            $amountAvaible = $amountAvaible + $value->amount;
                                                                                                        }
                                                                                                          
                                                                                                    }
                                                                                        
                                                                                                }
                                                                                                return  ['amountAvailable'=>$amountAvaible, 'SendPay'=> $amountAvaibleSendPay];
                                                                                            }
                                                                                            public  function statsTransactionsAmountNoSendReceive(){
                                                                                                $transactionsOM = 0 ;
                                                                                                $transactionsMOMO = 0 ;
                                                                                                $amountsMOMO = 0 ;
                                                                                                $amountsOM = 0 ;
                                                                                                
                                                                                                //$transactionsProject = $this->getPayerTontinesSendReceiveNo()->all();
                                                                                                $transactionsProject = $this->getPayerTontinesSendReceiveStepMemberNoPayCurrentSuccess()->all();
                                                                                                    
                                                                                                foreach ($transactionsProject as $valueTransaction) {
                                                                                                    if($valueTransaction->provider == PayerTontine::PROVIDER_MOMO){
                                                                                                        $transactionsMOMO++;
                                                                                                        $amountsMOMO = $amountsMOMO + $valueTransaction->amount ;
                                                                                                    }elseif($valueTransaction->provider == PayerTontine::PROVIDER_OM){
                                                                                                        $transactionsOM++;
                                                                                                        $amountsOM = $amountsOM + $valueTransaction->amount ;
                                                                                                    }
                                                                                                    
                                                                                                }
                                                                                                $TotalAmount = $amountsOM + $amountsMOMO ;
                                                                                                return  [
                                                                                                    'Transactions'=>[
                                                                                                        'TransactionsOM'=>$transactionsOM,
                                                                                                        'TransactionsMOMO'=>$transactionsMOMO,
                                                                                                        'TotalTransactions'=>$transactionsOM + $transactionsMOMO
                                                                                                    ],
                                                                                                    'Amounts'=>[
                                                                                                        'AmountOM'=>$amountsOM,
                                                                                                        'AmountMOMO'=>$amountsMOMO,
                                                                                                        'TotalAmount'=>$TotalAmount
                                                                                                    ],
                                                                                                    'DataMemberReceive'=>MemberProjet::getNextMemberCanReceive($this->id,$TotalAmount)
                                                                                                ];
                                                                                            }
                                                                                            public  function statsManyTransactionsAmountNoSendReceive(){
                                                                                             
                                                                                        
                                                                                                //get the list of all member can received 
                                                                                                // get all trasaction for current member
                                                                                                // add data stats
                                                                                                //send all
                                                                                                $orderCurrent =  MemberProjet::getNextOrderMember($this->id);
                                                                                        
                                                                                                $listMembersCanReceive = MemberProjet::getNextManyMemberCanReceive($this->id,$orderCurrent);
                                                                                                $modelActiveStep = StepTontine::getEndModel($this->id);
                                                                                        
                                                                                                $data = [] ;
                                                                                                foreach ($listMembersCanReceive as $value) {
                                                                                                    $transactionsOM = 0 ;
                                                                                                    $transactionsMOMO = 0 ;
                                                                                                    $amountsMOMO = 0 ;
                                                                                                    $amountsOM = 0 ;
                                                                                                    
                                                                                                    $transactionsProject = $this->getPayerTontinesSendReceiveStepMemberNoPayCurrentParam($modelActiveStep->id,$value['member']->id,$value['memberPlace'])->all();
                                                                                                
                                                                                                    foreach ($transactionsProject as $valueTransaction) {
                                                                                                        if($valueTransaction->provider == PayerTontine::PROVIDER_MOMO){
                                                                                                            $transactionsMOMO++;
                                                                                                            $amountsMOMO = $amountsMOMO + $valueTransaction->amount ;
                                                                                                        }elseif($valueTransaction->provider == PayerTontine::PROVIDER_OM){
                                                                                                            $transactionsOM++;
                                                                                                            $amountsOM = $amountsOM + $valueTransaction->amount ;
                                                                                                        }
                                                                                                        
                                                                                                    }
                                                                                                    $TotalAmount = $amountsOM + $amountsMOMO ;
                                                                                                    $datas[]=  [
                                                                                                        'Transactions'=>[
                                                                                                            'TransactionsOM'=>$transactionsOM,
                                                                                                            'TransactionsMOMO'=>$transactionsMOMO,
                                                                                                            'TotalTransactions'=>$transactionsOM + $transactionsMOMO
                                                                                                        ],
                                                                                                        'Amounts'=>[
                                                                                                            'AmountOM'=>$amountsOM,
                                                                                                            'AmountMOMO'=>$amountsMOMO,
                                                                                                            'TotalAmount'=>$TotalAmount
                                                                                                        ],
                                                                                                        'DataMemberReceive'=>[
                                                                                                            'member'=>$value['member'],
                                                                                                            'order'=>$orderCurrent,
                                                                                                            'memberPlace'=>$value['memberPlace'],
                                                                                                            'dataBank'=>DataBankOperator::getAllByMember($value['member']->id,$TotalAmount),
                                                                                                            'step'=>$modelActiveStep
                                                                                                        ]
                                                                                                    ];
                                                                                                }
                                                                                                return $datas;
                                                                                            }
                                                                                        
                                                                                            public  function statsTransactionsAmountNoSendReceiveByOne($stepId,$memberId,$memberPlace=1){
                                                                                                
                                                                                                $amountAvaible = 0 ;
                                                                                                
                                                                                                //$transactionsProject = $this->getPayerTontinesSendReceiveNo()->all();
                                                                                                $transactionsProject = $this->getPayerTontinesSendReceiveStepMemberNoPayCurrentParam($stepId,$memberId,$memberPlace)->all();
                                                                                                    
                                                                                                foreach ($transactionsProject as $valueTransaction) {
                                                                                                    
                                                                                                    $amountAvaible = $amountAvaible + $valueTransaction->amount ;
                                                                                                }
                                                                                                return $amountAvaible ;
                                                                                            }
                                                                                            public function UpdateSeeAllMember(){
                                                                                                if( $this->allPeopleSee != 1){
                                                                                                    
                                                                                                    $this->allPeopleSee = 1 ;
                                                                                                    return $this->save(false)  ;
                                                                                                }
                                                                                                return false ;
                                                                                            }
                                                                                            
                                                                                            
                                                                                            static function SetPrivateMember($projet){
                                                                                               if($projet->allPeopleSee != 0){
                                                                                                    $projet->allPeopleSee =  0;
                                                                                                    return $projet->save(false);
                                                                                                }
                                                                                                return false ;
                                                                                            }
                                                                                            static function isClose($id){
                                                                                                return self::findOne(['id'=>$id, 'status'=>self::STATUS_CLOSE]) != null ? true : false ; 
                                                                                            }
                                                                                            public function checkIfCommissionParrain(){
                                                                                                return $this->amountParrainSend != null ? true : false ;
                                                                                            }
                                                                                            public function checkNumberRoundByStep($number){
                                                                                                //get Member in this projet
                                                                                                $members = $this->getMemberProjets()->count();
                                                                                                 
                                                                                                return [
                                                                                                    'NUMBER_MEMBER_TOTAL'=> $members,
                                                                                                    'NUMBER_MEMBER_BY_STEP'=> $number,
                                                                                                    'NUMBER_ROUND_BY_STEP'=> ceil($members/$number)
                                                                                                ];
                                                                                            }
                                                                                            public function beforeSave($insert)
                                                                                            {
                                                                                                // 
                                                                                                if($this->isNewRecord){
                                                                                                    /*if($this->association->catgoryDocumentId === Associations::CODE_ASSOCIATION_TYPE_TONTINE ){
                                                                                                        $this->is_tontine=1 ;
                                                                                                    }*/
                                                                                                    if($this->is_tontine==1){
                                                                                                        $this->visibility =  1;
                                                                                                        $this->allPeopleSee =  0;
                                                                                                        $this->commission = 1;
                                                                                                    }
                                                                                                    $this->createdAt = DateManager::dateNowDateTime();
                                                                                                    
                                                                                                }else{
                                                                                                    $this->updatedAt = DateManager::dateNowDateTime();
                                                                                                }
                                                                                        
                                                                                                return true;
                                                                                            }
                                                                                            /*
                                                                                            public function afterSave($insert, $changedAttributes)
                                                                                            {
                                                                                                if(!$this->isNewRecord and $this->status == self::STATUS_CLOSE){
                                                                                                    $this->dateClose = DateManager::dateNowDateTime();
                                                                                                
                                                                                                }
                                                                                                return true; 
                                                                                            }
                                                                                            */
                                                                                            /**
                                                                                             * @param $position_in_array_File
                                                                                             * @return bool
                                                                                             */
                                                                                            public static function saveFile($position_in_array_File,$attribute) {
                                                                                                return Filemanager::UploadImagesCompress(
                                                                                                    Yii::getAlias('@PathFiles'),
                                                                                                    Yii::getAlias('@PathPost'),
                                                                                                    'post',
                                                                                                    $attribute,
                                                                                                    $position_in_array_File
                                                                                                );
                                                                                            }
                                                                                            public function afterSave($insert, $changedAttributes) {
                                                                                                
                                                                                                parent::afterSave($insert, $changedAttributes);
                                                                                                    // enregistrement du fichier s'il a ete envoyé
                                                                                                        if(isset($_FILES['file'])) { // Si le formulaire est envoyé
                                                                                                            
                                                                                                            $fichier_temp = $_FILES['file']['tmp_name'];
                                                                                                            $totalFileSend= count($fichier_temp);
                                                                                                            
                                                                                                            for($i=0; $i<$totalFileSend; $i++) {
                                                                                                                $DocumentTontine= new DocumentTontine();
                                                                                                                $DocumentTontine->tontineId= $this->id;
                                                                                                                // upload du fichier encours dans le tableau $fichier_temp
                                                                                                                $data=self::saveFile($i,'file');
                                                                                                                $DocumentTontine->file = $data['name'];
                                                                                                                $DocumentTontine->width = $data['width'];
                                                                                                                $DocumentTontine->height = $data['height'];
                                                                                                                $DocumentTontine->save(false);
                                                                                                            }
                                                                                                        }
                                                                                        
                                                                                                        
                                                                                                    return true;
                                                                                            }
                                                                                          
                                                                                        
                                                                                            
                                                                                        }
                                                                                                                                                                                'memberPlace'=>$member->memberPlace
                                                                                    ])->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendReceiveStepMemberNoPayCurrentParam($lastStep,$member,$memberPlace=1)
    {
        
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'stepTontineId'=>$lastStep,
                                                                                        'memberId'=>Yii::$app->user->id,
                                                                                        'memberReceiveTontineId'=>$member,
                                                                                        'memberPlace'=>$memberPlace
                                                                                    ])->orderBy("createdAt DESC");
    }
    public function getPayerTontinesSendReceiveStepAllNoPayCurrentParam($lastStep,$member,$memberPlace=1)
    {
        
        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1,
                                                                                        'is_pay'=>PayerTontine::PAYMENT_SEND_TO_BANK_NO,
                                                                                        'stepTontineId'=>$lastStep,
                                                                                        'memberReceiveTontineId'=>$member,
                                                                                        'memberPlace'=>$memberPlace
                                                                                    ])->orderBy("createdAt DESC");
    }

    public function getPayerTontinesSendReceiveStepOneMember()
    {
        //can add filter member contributed for memberId received
        if(isset($_GET['stepId']) and isset($_GET['memberId']) and isset($_GET['memberPlace'])){
            $stepId = $_GET['stepId'];
            $memberId = $_GET['memberId'];
            $memberPlace = $_GET['memberPlace'];
            return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                [
                    'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                    'fromTontine'=>1,
                    'stepTontineId'=>$stepId,
                    'memberReceiveTontineId'=>$memberId,
                    'memberPlace'=>$memberPlace
                ])->orderBy("createdAt DESC");
        }
        return null;
    }
    public function getPayerTontinesSendReceiveStepOneMemberParam($stepId,$memberId,$memberPlace)
    {
        $member = MemberProjet::getNextMember($this->id);

        return $this->hasMany(PayerTontine::class, ['tontineId' => 'id'])->where(
                [
                    'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                    'fromTontine'=>1,
                    'stepTontineId'=>$stepId,
                    'memberReceiveTontineId'=>$member->memberId,
                    'memberId'=>$memberId,
                    'memberPlace'=>$member->memberPlace,
                    'memberPlacePay'=>$memberPlace
                ])->orderBy("createdAt DESC");
    }
    public function getProjets()
    {
        return $this->hasMany(ProjetActiviteStructure::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>1,
                                                                                    ])->orderBy("name ASC");
    }
    public function getProjetsPending()
    {
        return $this->hasMany(ProjetActiviteStructure::class, ['tontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>0,
                                                                                    ])->orderBy("name ASC");
    }
    /**
    * Gets query for [[StepTontines]].
    *
    * @return \yii\db\ActiveQuery
    */
   public function getStepTontines()
   {
       return $this->hasMany(StepTontine::class, ['tontineId' => 'id'])->orderBy("name DESC");;
   }
   /**
   * Gets query for [[StepTontines]].
   *
   * @return \yii\db\ActiveQuery
   */
  public function getLastStepTontines()
  {
      return $this->hasMany(StepTontine::class, ['tontineId' => 'id'])->where(['status'=>1])->limit(1);;
  }
  /**
   * Gets query for [[WantToPayReceiveTontines]].
   *
   * @return \yii\db\ActiveQuery
   */
  public function getWantToPayReceiveTontines()
  {
      return $this->hasMany(WantToPayReceiveTontine::class, ['tontineId' => 'id']);
  }
  /**
   * Gets query for [[WantToPayReceiveTontines]].
   *
   * @return \yii\db\ActiveQuery
   */
  public function getWantToPayReceiveTontinesPending()
  {
      return $this->hasMany(WantToPayReceiveTontine::class, ['tontineId' => 'id'])->where(['status'=>0])->orderBy('createdAt DESC');
  }
  /**
   * Gets query for [[WantToPayReceiveTontines]].
   *
   * @return \yii\db\ActiveQuery
   */
  public function getWantToPayReceiveTontinesValidate()
  {
      return $this->hasMany(WantToPayReceiveTontine::class, ['tontineId' => 'id'])->where(['status'=>1])->orderBy('createdAt DESC');
  }
    public function countNoteActivities()
    {
        $activities = $this->getProjets()->all();
        $count = 0 ;
        if($activities != null){
            foreach($activities as $value){
                $count = $count + $value->getNotationProjetActivities()->count();
            }

        }
        return $count ;
    }

    static function findById($id){
        return self::findOne(['id'=>$id]);
    }

    public function getTotalTransactAmount(){
        $totalAmount = 0 ;
        
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value){
            if($value->memberId == Yii::$app->user->id){
                
                if(self::TYPE_PROJET_LOANS == $this->type){
                    $totalAmount = $totalAmount + $value->amountLoans;
                }elseif(self::TYPE_PROJET_SALE == $this->type AND $this->commission == 0){
                    $totalAmount = $totalAmount + $value->amount + $value->commission;
                }else{
                    $totalAmount = $totalAmount + $value->amount;
                }
                    
            }elseif(!Yii::$app->user->isGuest){
                if(Yii::$app->user->identity->role != 'member'){
                        $totalAmount = $totalAmount + $value->amount;
                }
            }
        }
        return $totalAmount;
    }

    public function totalTransactions(){
        $totalTransactions= 0 ;
        $providerOM = 0;
        $providerMOMO = 0;
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value){
            if($value->provider == PayerTontine::PROVIDER_MOMO){
                $providerMOMO++;
            }else if($value->provider == PayerTontine::PROVIDER_OM){
                $providerOM++;
            }
        }
        return  ['Total'=>$providerOM + $providerMOMO, 'OM'=>$providerOM, 'MOMO'=>$providerMOMO];
    }

    public function TotalTransactionsProvider($provider){
        $totalTransactions = 0 ;
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value)
        {
            if($value->provider == $provider){
                $totalTransactions++;
            }
        }
        return $totalTransactions;
    }
    public function TotalAmountProviderCurrentGolds(){
        $models = $this->getPayerTontinesMemberNotUsedProduct(Yii::$app->user->id)->all();
        $amountMOMO =0 ;
        $amountOM =0 ;
        $gold=true;
        foreach ($models as $value)
        {
            if($value->gold == 0){
                if($value->provider == PayerTontine::PROVIDER_MOMO){
                    $amountMOMO = $amountMOMO + $value->amount;
                }else if($value->provider == PayerTontine::PROVIDER_OM){
                    $amountOM = $amountOM + $value->amount;
                } 
            }elseif($gold){
                if($value->provider == PayerTontine::PROVIDER_MOMO){
                    $amountMOMO = $amountMOMO + $value->amount;
                }else if($value->provider == PayerTontine::PROVIDER_OM){
                    $amountOM = $amountOM + $value->amount;
                } 
                $gold= false;
            }
        }
        return  ['Total'=>$amountOM + $amountMOMO, 'OM'=>$amountOM, 'MOMO'=>$amountMOMO];
    }

    public function TotalTransactAmountProjet(){
        $totalAmount = 0 ;
        
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value){
            $totalAmount = $totalAmount + $value->amount;
        }
        return $totalAmount;
    }

    public function TotalTransactAmountNoSendBank(){
        $totalAmount = 0 ;
        
        $models = $this->getPayerTontinesSendBankNo()->all();
        foreach ($models as $value){
            $totalAmount = $totalAmount + $value->amount;
        }
        return $totalAmount;
    }
    public function TotalTransactAmountSendBankOk(){
        $totalAmount = 0 ;
        
        $models = $this->getPayerTontinesSendBankOk()->all();
        foreach ($models as $value){
            $totalAmount = $totalAmount + $value->amount;
        }
        return $totalAmount;
    }

    public function TotalTransactAmountProvider($provider){
        $totalAmount = 0 ;
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value)
        {
            if($value->memberId == Yii::$app->user->id){
                if($value->provider == $provider){
                       
                    if(self::TYPE_PROJET_LOANS == $this->type){
                        $totalAmount = $totalAmount + $value->amountLoans;
                    }elseif(self::TYPE_PROJET_SALE == $this->type AND $this->commission == 0){
                        // set good amount after pay with commission
                        $totalAmount = $totalAmount + $value->amount + $value->commission;
                    }else{
                        $totalAmount = $totalAmount + $value->amount;
                    }
                }
            }elseif(!Yii::$app->user->isGuest){
                if(Yii::$app->user->identity->role != 'member'){
                    if($value->provider == $provider){
                        $totalAmount = $totalAmount + $value->amount;
                    }
                }
            }
        }
        return $totalAmount;
    }
    public function totalTransactionCotisation(){
        $amountSendToReceive = 0;
        $amountAvaible = 0;
        $providerMOMO = 0;
        $providerOM = 0;
        $providerOMTransaction = 0;
        $providerMOMOTransaction = 0;
        $models = $this->getPayerTontinesSendReceive()->all();
        foreach ($models as $value){
            if($value->is_pay == 1){
                $amountSendToReceive = $amountSendToReceive + $value->amount;
            }else{
                $amountAvaible = $amountAvaible + $value->amount;
            }
            if($value->provider == PayerTontine::PROVIDER_MOMO){
                $providerMOMO = $providerMOMO + $value->amount;
                $providerMOMOTransaction++;
            }else if($value->provider == PayerTontine::PROVIDER_OM){
                $providerOM = $providerOM + $value->amount;
                $providerMOMOTransaction++;
            }
        }
        return  [
                    
            'OMGlobal'=> [
                'amount'=>$providerOM,
                'transaction'=>$providerOMTransaction
            ],
            'MOMOGlobal'=> [
                'amount'=>$providerMOMO,
                'transaction'=>$providerMOMOTransaction
            ],
            'amountAvailable'=>$amountAvaible, 
            'amountSendToReceive'=>$amountSendToReceive
        ];
    }
    public function totalTransactionCotisationCurrent(){
        $amountAvaible = 0;
        $amountAvaibleGlobal = 0;
        $lastStep = $this->getLastStepTontines()->one();
        //$member = MemberProjet::getNextMember($this->id);
        $memberRecieve= MemberProjet::getNextMemberCanReceive($this->id,0);
        $countMember = $this->getMemberProjets()->count();

        if($memberRecieve == null OR $lastStep == null){
            return  [
                
            'OMGlobal'=> [
                'amount'=>0,
                'transaction'=>0
            ],
            'MOMOGlobal'=> [
                'amount'=>0,
                'transaction'=>0
            ],
                'amountAvailable'=>0, 
                'reste'=> 0,
                'amountAvailableGlobal'=>0,
                'nextReceiveMember'=>null,
                'step'=>null,
                'countMember'=>$countMember
            ];
        }
        $models = $this->getPayerTontinesSendReceiveStepMemberNoPayCurrentParam($lastStep->id,$memberRecieve['member']->id,$memberRecieve['memberPlace'])->all();
        
        foreach ($models as $value){
            $amountAvaible = $amountAvaible + $value->amount;
            
        }
        $providerMOMO = 0 ;
        $providerMOMOTransaction = 0 ;
        $providerOMTransaction = 0;
        $providerOM = 0;
        $modelsAll = $this->getPayerTontinesSendReceiveStepAllNoPayCurrentParam($lastStep->id,$memberRecieve['member']->id,$memberRecieve['memberPlace'])->all();
        foreach ($modelsAll as $value){
            $amountAvaibleGlobal = $amountAvaibleGlobal + $value->amount;
            if($value->provider == PayerTontine::PROVIDER_MOMO){
                $providerMOMO = $providerMOMO + $value->amount;
                $providerMOMOTransaction++ ;
            }else if($value->provider == PayerTontine::PROVIDER_OM){
                $providerOM = $providerOM + $value->amount;
                $providerOMTransaction++;
            }
            
        }
        return  [
            'OMGlobal'=> [
                'amount'=>$providerOM,
                'transaction'=>$providerOMTransaction
            ],
            'MOMOGlobal'=> [
                'amount'=>$providerMOMO,
                'transaction'=>$providerMOMOTransaction
            ],
            'amountAvailable'=>$amountAvaible, 
            'amountAvailableGlobal'=>$amountAvaibleGlobal, 
            'reste'=> $this->totalAmount - $amountAvaible,
            'nextReceiveMember'=> $memberRecieve['member'],
            'dataBank'=> $memberRecieve['dataBank'],
            'OrderMember'=> $memberRecieve['order'],
            'memberPlace'=> $memberRecieve['memberPlace'],
            'step'=>$lastStep,
            'countMember'=>$countMember
        ];
    }


    //// ABOUT LOANS 
    
    public function totalTransactionLoans(){
        $amountAvaible = 0;
        $providerMOMO = 0;
        $providerOM = 0;
        $providerOMTransaction = 0;
        $providerMOMOTransaction = 0;
        $commission = 0 ; 
        $models = $this->getTransactionDepositLoans()->all();
        foreach ($models as $value){
            $amountAvaible = $amountAvaible + $value->amount;
            if($value->amount > $this->amountLoans){
                $commission = $commission + ($value->amount - $this->amountLoans); 
            }
               
            if($value->provider == PayerTontine::PROVIDER_MOMO){
                $providerMOMO = $providerMOMO + $value->amount;
                $providerMOMOTransaction++;
            }else if($value->provider == PayerTontine::PROVIDER_OM){
                $providerOM = $providerOM + $value->amount;
                $providerMOMOTransaction++;
            }
        }
        return  [
                    
            'OMGlobal'=> [
                'amount'=>$providerOM,
                'transaction'=>$providerOMTransaction
            ],
            'MOMOGlobal'=> [
                'amount'=>$providerMOMO,
                'transaction'=>$providerMOMOTransaction
            ],
            'amountAvailable'=>$amountAvaible,
            'commission'=>$commission
        ];
    }

    public function totalTransactionLoansCurrent(){
        $amountAvaibleGlobal = 0;
        $providerMOMO = 0 ;
        $providerMOMOTransaction = 0 ;
        $providerOMTransaction = 0;
        $providerOM = 0;
        $commission = 0 ; 
        $modelsDepositLoans = $this->getTransactionDepositLoans()->all();

        foreach ($modelsDepositLoans as $valueDepositLoans){
            
            $stats = $valueDepositLoans->getStatsLoansDeposit();
            if(isset($stats['Amounts'])){
                $amountAvaibleGlobal = $amountAvaibleGlobal + $stats['Amounts']['TotalAmount'];
                $providerMOMO = $providerMOMO + $stats['Amounts']['AmountMOMO'] ;
                $providerMOMOTransaction = $providerMOMOTransaction + $stats['Transactions']['TransactionsMOMO'] ;
                $providerOMTransaction = $providerOMTransaction + $stats['Transactions']['TransactionsOM'];
                $providerOM = $providerOM + $stats['Amounts']['AmountOM'];
                if($stats['Amounts']['TotalAmount'] > $this->amountLoans){
                    $commission = $commission + ($stats['Amounts']['TotalAmount'] - $this->amountLoans);
                }
            }

        }
        return  [
            'OMGlobal'=> [
                'amount'=>$providerOM,
                'transaction'=>$providerOMTransaction
            ],
            'MOMOGlobal'=> [
                'amount'=>$providerMOMO,
                'transaction'=>$providerMOMOTransaction
            ],
            'amountAvailableGlobal'=>$amountAvaibleGlobal, 
            'commission'=> $commission
        ];
    }
    public function totalAmountMemberCotisationCurrent($member,$memberPlace=1){
        $amountAvaible = 0;
        $amountAvaibleSendPay = 0;
        $lastStep = $this->getLastStepTontines()->one();
        if($lastStep != null){
            $models = $this->getPayerTontinesSendReceiveStepOneMemberParam($lastStep->id,$member,$memberPlace)->all();
            foreach ($models as $value){
                if($value->is_pay ==PayerTontine::PAYMENT_SEND_TO_BANK_OK){
                    $amountAvaibleSendPay = $amountAvaibleSendPay + $value->amount;
                }else{
                    $amountAvaible = $amountAvaible + $value->amount;
                }
                  
            }

        }
        return  ['amountAvailable'=>$amountAvaible, 'SendPay'=> $amountAvaibleSendPay];
    }
    public  function statsTransactionsAmountNoSendReceive(){
        $transactionsOM = 0 ;
        $transactionsMOMO = 0 ;
        $amountsMOMO = 0 ;
        $amountsOM = 0 ;
        
        //$transactionsProject = $this->getPayerTontinesSendReceiveNo()->all();
        $transactionsProject = $this->getPayerTontinesSendReceiveStepMemberNoPayCurrentSuccess()->all();
            
        foreach ($transactionsProject as $valueTransaction) {
            if($valueTransaction->provider == PayerTontine::PROVIDER_MOMO){
                $transactionsMOMO++;
                $amountsMOMO = $amountsMOMO + $valueTransaction->amount ;
            }elseif($valueTransaction->provider == PayerTontine::PROVIDER_OM){
                $transactionsOM++;
                $amountsOM = $amountsOM + $valueTransaction->amount ;
            }
            
        }
        $TotalAmount = $amountsOM + $amountsMOMO ;
        return  [
            'Transactions'=>[
                'TransactionsOM'=>$transactionsOM,
                'TransactionsMOMO'=>$transactionsMOMO,
                'TotalTransactions'=>$transactionsOM + $transactionsMOMO
            ],
            'Amounts'=>[
                'AmountOM'=>$amountsOM,
                'AmountMOMO'=>$amountsMOMO,
                'TotalAmount'=>$TotalAmount
            ],
            'DataMemberReceive'=>MemberProjet::getNextMemberCanReceive($this->id,$TotalAmount)
        ];
    }
    public  function statsManyTransactionsAmountNoSendReceive(){
     

        //get the list of all member can received 
        // get all trasaction for current member
        // add data stats
        //send all
        $orderCurrent =  MemberProjet::getNextOrderMember($this->id);

        $listMembersCanReceive = MemberProjet::getNextManyMemberCanReceive($this->id,$orderCurrent);
        $modelActiveStep = StepTontine::getEndModel($this->id);

        $data = [] ;
        foreach ($listMembersCanReceive as $value) {
            $transactionsOM = 0 ;
            $transactionsMOMO = 0 ;
            $amountsMOMO = 0 ;
            $amountsOM = 0 ;
            
            $transactionsProject = $this->getPayerTontinesSendReceiveStepMemberNoPayCurrentParam($modelActiveStep->id,$value['member']->id,$value['memberPlace'])->all();
        
            foreach ($transactionsProject as $valueTransaction) {
                if($valueTransaction->provider == PayerTontine::PROVIDER_MOMO){
                    $transactionsMOMO++;
                    $amountsMOMO = $amountsMOMO + $valueTransaction->amount ;
                }elseif($valueTransaction->provider == PayerTontine::PROVIDER_OM){
                    $transactionsOM++;
                    $amountsOM = $amountsOM + $valueTransaction->amount ;
                }
                
            }
            $TotalAmount = $amountsOM + $amountsMOMO ;
            $datas[]=  [
                'Transactions'=>[
                    'TransactionsOM'=>$transactionsOM,
                    'TransactionsMOMO'=>$transactionsMOMO,
                    'TotalTransactions'=>$transactionsOM + $transactionsMOMO
                ],
                'Amounts'=>[
                    'AmountOM'=>$amountsOM,
                    'AmountMOMO'=>$amountsMOMO,
                    'TotalAmount'=>$TotalAmount
                ],
                'DataMemberReceive'=>[
                    'member'=>$value['member'],
                    'order'=>$orderCurrent,
                    'memberPlace'=>$value['memberPlace'],
                    'dataBank'=>DataBankOperator::getAllByMember($value['member']->id,$TotalAmount),
                    'step'=>$modelActiveStep
                ]
            ];
        }
        return $datas;
    }

    public  function statsTransactionsAmountNoSendReceiveByOne($stepId,$memberId,$memberPlace=1){
        
        $amountAvaible = 0 ;
        
        //$transactionsProject = $this->getPayerTontinesSendReceiveNo()->all();
        $transactionsProject = $this->getPayerTontinesSendReceiveStepMemberNoPayCurrentParam($stepId,$memberId,$memberPlace)->all();
            
        foreach ($transactionsProject as $valueTransaction) {
            
            $amountAvaible = $amountAvaible + $valueTransaction->amount ;
        }
        return $amountAvaible ;
    }
    public function UpdateSeeAllMember(){
        if( $this->allPeopleSee != 1){
            
            $this->allPeopleSee = 1 ;
            return $this->save(false)  ;
        }
        return false ;
    }
    
    
    static function SetPrivateMember($projet){
       if($projet->allPeopleSee != 0){
            $projet->allPeopleSee =  0;
            return $projet->save(false);
        }
        return false ;
    }
    static function isClose($id){
        return self::findOne(['id'=>$id, 'status'=>self::STATUS_CLOSE]) != null ? true : false ; 
    }
    public function checkIfCommissionParrain(){
        return $this->amountParrainSend != null ? true : false ;
    }
    public function checkNumberRoundByStep($number){
        //get Member in this projet
        $members = $this->getMemberProjets()->count();
         
        return [
            'NUMBER_MEMBER_TOTAL'=> $members,
            'NUMBER_MEMBER_BY_STEP'=> $number,
            'NUMBER_ROUND_BY_STEP'=> ceil($members/$number)
        ];
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            /*if($this->association->catgoryDocumentId === Associations::CODE_ASSOCIATION_TYPE_TONTINE ){
                $this->is_tontine=1 ;
            }*/
            if($this->is_tontine==1){
                $this->visibility =  1;
                $this->allPeopleSee =  0;
                $this->commission = 1;
            }
            $this->createdAt = DateManager::dateNowDateTime();
            
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
    /*
    public function afterSave($insert, $changedAttributes)
    {
        if(!$this->isNewRecord and $this->status == self::STATUS_CLOSE){
            $this->dateClose = DateManager::dateNowDateTime();
        
        }
        return true; 
    }
    */
    /**
     * @param $position_in_array_File
     * @return bool
     */
    public static function saveFile($position_in_array_File,$attribute) {
        return Filemanager::UploadImagesCompress(
            Yii::getAlias('@PathFiles'),
            Yii::getAlias('@PathPost'),
            'post',
            $attribute,
            $position_in_array_File
        );
    }
    public function afterSave($insert, $changedAttributes) {
        
        parent::afterSave($insert, $changedAttributes);
            // enregistrement du fichier s'il a ete envoyé
                if(isset($_FILES['file'])) { // Si le formulaire est envoyé
                    
                    $fichier_temp = $_FILES['file']['tmp_name'];
                    $totalFileSend= count($fichier_temp);
                    
                    for($i=0; $i<$totalFileSend; $i++) {
                        $DocumentTontine= new DocumentTontine();
                        $DocumentTontine->tontineId= $this->id;
                        // upload du fichier encours dans le tableau $fichier_temp
                        $data=self::saveFile($i,'file');
                        $DocumentTontine->file = $data['name'];
                        $DocumentTontine->width = $data['width'];
                        $DocumentTontine->height = $data['height'];
                        $DocumentTontine->save(false);
                    }
                }

                
            return true;
    }
  

    
}
