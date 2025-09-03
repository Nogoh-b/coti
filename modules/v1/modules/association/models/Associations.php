<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\components\StringManager;
use app\modules\v1\modules\account\models\Image;
use app\modules\v1\modules\account\models\User;
use app\modules\v1\modules\admin\models\Documents;
use app\modules\v1\modules\location\models\District;
use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\modules\admin\models\CategoryDocument;
use app\modules\v1\modules\loans\models\Commission;
use app\modules\v1\modules\loans\models\TransactionDepositLoans;
use app\modules\v1\modules\salary\models\SalaryMember;
use app\modules\v1\modules\salary\models\TransactionDepositSalary;
use linslin\yii2\curl;
use Yii;
use yii\helpers\ArrayHelper;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\modules\epargne\services\CompteEpargneService;
/**
 * This is the model class for table "associations".
 *
 * @property int $id
 * @property int|null $districtId
 * @property int|null $member
 * @property int|null $parentStructureId
 * @property string|null $name
 * @property string|null $description
 * @property string|null $code
 * @property string|null $codeCash
 * @property string|null $codeParrain
 * @property string|null $phone1
 * @property string|null $phone2
 * @property string|null $logo
 * @property int|null $catgoryDocumentId
 * @property int $status 0= pendding 
 * @property int $visibility 
 * @property int $validateMember 0= validateMember
 1= valide
 2= desactived
 * @property string|null $dateValidation
 * @property string $createdAt
 * @property string $updatedAt
 * @property string|null $deletedAt
 *
 * @property Commission[] $commissions
 * @property AssociationDocuments[] $associationDocuments
 * @property AssociationMembers[] $associationMembers
 * @property District $district
 * @property Documents[] $documents
 * @property CategoryDocument $catgoryDocument
 * @property DataSendToBankStructure $dataSendToBankStructure
 * @property User $user
 * @property Personne[] $members
 * @property SalaryMember[] $salaryMembers
 * @property SendToBank[] $sendToBank
 * @property Associations $parentStructure
 * @property Tontines[] $tontines 
 * @property Category[] $categories
 * @property PersonneInBankSystem[] $personneInBankSystems
 * @property WantToPayReceiveTontine[] $wantToPayReceiveTontines
 * @property WantToPayReceiveTontine[] $wantToPayReceiveTontines0
 * @property TransactionDepositSalary[] $transactionDepositSalaries
 * @property TransactionDepositLoans[] $transactionDepositLoans
 */
class Associations extends \yii\db\ActiveRecord
{

    
    const STATUS_PENDING=0;
    const STATUS_VALIDATE=1;
    const CODE_ASSOCIATION_TYPE_TONTINE = 17;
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
            [['id', 'districtId', 'parentStructureId', 'status','validateMember','member'], 'integer'],
            [['description','objectif'], 'string'],
            [['dateValidation', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['name', 'code','codeParrain', 'phone1', 'phone2', 'logo'], 'string', 'max' => 255],
            [[ 'phone1', 'phone2'], 'string', 'max' => 50],
            [[ 'codeCash'], 'string', 'max' => 100],
            [['id'], 'unique'],
          //  [['phone2'], 'unique'],
            [['codeCash'], 'unique'],
            ['visibility', 'in', 'range' => [0, 1]],
           // [['phone1'], 'unique'],
            [['districtId'], 'exist', 'skipOnError' => true, 'targetClass' => District::class, 'targetAttribute' => ['districtId' => 'id']],
            [['catgoryDocumentId'], 'exist', 'skipOnError' => true, 'targetClass' => CategoryDocument::class, 'targetAttribute' => ['catgoryDocumentId' => 'id']],
            [['id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id' => 'id']],
            [['parentStructureId'], 'exist', 'skipOnError' => true, 'targetClass' => Associations::class, 'targetAttribute' => ['parentStructureId' => 'id']],

        ];
    }
    public function fields() {
        $fields=parent::fields();
        unset(
            $fields['districtId'],
            $fields['parent_id'],
            $fields['codeCash'],
            $fields['catgoryDocumentId'],
        );
        
        return $fields +[
            
            'mail'=>function ($model) {
                return $model->user->email ;
            },
            'type'=>function ($model) {
                return $model->user->role ;
            },
            'type_structure'=>function ($model) {
                return $model->catgoryDocument ;
            },
            'categories'=>function ($model) {
                return $model->categories ;
            },
            'localisation'=>function ($model) {
                return $model->district ;
            },

            'count_tontine'=>function ($model) {
                return (integer)$model->getTontines()->count() ;
            },
            'count_member'=>function ($model) {
                return (integer)$model->getMembers()->count() ;
            },
            'statPayment'=>function ($model) {
            
                if(!Yii::$app->user->isGuest){
                        return $model->getStats(); //a revoir
                        if(Yii::$app->user->id == $this->id OR Yii::$app->user->identity->role == User::TYPE_ACCOUNT_ADMIN OR  Yii::$app->user->identity->role == User::TYPE_ACCOUNT_SUPER_ADMIN ){
                            return $model->getStats();
                        }
                            
            }
                return null;
                
            },
            
            'stats'=>function ($model) {
                $sa_number = '';
                if($model && sizeof($model->personneInBankSystems) > 0 )
                    $sa_number = $model->personneInBankSystems[0]['number_saving_account'];
                $saService = new CompteEpargneService();
                $stats = $sa_number != '' ? $saService->stats($sa_number)['data'] : null;
                if($stats){
                    $stats['salary']['employees'] = count($model->salaryMembers);
                }
                return $stats ;
            },            
            'dataBank'=>function ($model) {
               
                 /*$datas = $model->getDataSendToBankStructure()->one();
                  return $datas != null ? $datas : null ;
                  */
                  return null;
            },
            'solde'=>function ($model) {

                if($model->user->role == 'entreprise' OR $model->user->role == 'structure'){
                    return $model->getSoldeLoans() ;

                }
                return 0 ;
            },
            'statsSoldeLoans'=>function ($model) {
                if($model->user->role == 'entreprise'){
                    return $model->getStatsLoans() ;
                }
                return null ;
            },
            'statsStructure'=>function ($model) {
                if($model->user->role == 'entreprise'){
                    return $model->statsStructure() ;
                }
                return null ;
            },
            'count_note_activity'=>function ($model) {
                return $model->countNoteActivities() ;
            },
            'image_logo' => function ($model) {
                return $model->user->getImagesFormat(Image::TYPE_IMAGE_LOGO) ;
            },
            'image_banner' => function ($model) {
                return $model->user->getImagesFormat(Image::TYPE_IMAGE_BANNER) ;
            },
            'bank_systems' => function ($model) {
                return $model->personneInBankSystems; 
            },
            'Url' =>function(){
                return [
                    'Base'=> Yii::getAlias('@PathFilesOutSend'),
                    'PartialLogo' =>Yii::getAlias('@PathLogo'),
                    'PartialBanner' =>Yii::getAlias('@PathBanner')
                ] ;
            }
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
            'tontines',
            'categories'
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


    public function getPersonneInBankSystems()
    {
        return $this->hasMany(PersonneInBankSystem::class, ['personne_id' => 'id'])
            ->andOnCondition(['actor' => PersonneInBankSystem::ACTOR_ASSOCIATION])
            ->with('bankSystem')
            ->asArray();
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
     * Gets query for [[Categories]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(Category::class, ['associationId' => 'id']);
    }
    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructures()
    {
        return $this->hasMany(Associations::class, ['parentStructureId' => 'id'])->where(['status'=>self::STATUS_VALIDATE]);
    }
    /**
     * Gets query for [[Association]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getStructuresPending()
    {
        return $this->hasMany(Associations::class, ['parentStructureId' => 'id'])->where(['status'=>self::STATUS_PENDING]);
    }
    /**
     * Gets query for [[CatgoryDocument]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getCatgoryDocument()
    {
        return $this->hasOne(CategoryDocument::class, ['id' => 'catgoryDocumentId']);
    }
    
    /**
     * Gets query for [[AssociationMembers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMembers()
    {
        return $this->hasMany(AssociationMembers::class, ['associationId' => 'id'])->where(['status'=>1])->orderBy("createdAt DESC");
    }
    
    public function getMembersExport()
    {
        return $this->hasMany(AssociationMembers::class, ['associationId' => 'id'])->where(['status'=>1,'export'=>0]);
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
       * Gets query for [[Commissions]].
       *
       * @return \yii\db\ActiveQuery
       */
      public function getCommissions()
      {
          return $this->hasMany(Commission::class, ['associationId' => 'id']);
      }
      /**
         * Gets query for [[Commissions]].
         *
         * @return \yii\db\ActiveQuery
         */
        public function getCurrentCommissions($type)
        {
            return $this->hasMany(Commission::class, ['associationId' => 'id'])->where(['status'=>1,'type'=>$type])->orderBy('createdAt DESC')->one();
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
     * Gets query for [[DataSendToBankStructure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataSendToBankStructure()
    {
        return $this->hasOne(DataSendToBankStructure::class, ['structureId' => 'id']);
    }
    public function getDataSendToBankStructureProvider()
    {
        return $this->hasMany(DataSendToBankStructureProvider::class, ['structureId' => 'id']);
    }
    public function getDataSendToBankStructureProviderSuccess()
    {
        return $this->hasMany(DataSendToBankStructureProvider::class, ['structureId' => 'id'])->where(['status'=>1])->orderBy('createdAt DESC');
    }
    public function getDataSendToBankStructureProviderPending()
    {
        return $this->hasMany(DataSendToBankStructureProvider::class, ['structureId' => 'id'])->where(['status'=>0])->orderBy('createdAt DESC');
    }
    /**
     * Gets query for [[User]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'id']);
    }
    
    public function getMembersAll()
    {
        if(isset($_GET['date'])){
            return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members',
                                                        ['associationId' => 'id'],
                                                        function($query) {
                                                            $query->andOnCondition(['status' =>AssociationMembers::STATUS_VALIDATE]);
                                                            $query->orderBy('createdAt DESC');
                                                        });
        }
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members',
                                                        ['associationId' => 'id'],
                                                        function($query) {
                                                            $query->andOnCondition(['status' =>AssociationMembers::STATUS_VALIDATE]);
                                                        })->orderBy('name, first_name ASC');
    }
    public function getMembersAllExport()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members',
                                                        ['associationId' => 'id'],
                                                        function($query) {
                                                            $query->andOnCondition(['status' =>AssociationMembers::STATUS_VALIDATE]);
                                                        })->orderBy('name, first_name ASC');
    }
    public function getMembersAllPending()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberId'])->viaTable('association_members',
                                                        ['associationId' => 'id'],
                                                        function($query) {
                                                            $query->andOnCondition(['status' =>AssociationMembers::STATUS_PENDING]);
                                                        })->orderBy('name, first_name DESC');
    }

    /**git
     * Gets query for [[SendToBank]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSendToBank()
    {
        return $this->hasMany(SendToBankStructure::class, ['dataSendToBankId' => 'id'])->orderBy('createdAt DESC');
    }/**
     * Gets query for [[SendToBank]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSendToBankSuccess()
    {
        return $this->hasMany(SendToBankStructure::class, ['dataSendToBankId' => 'id'])->where(['status'=>1])->orderBy('createdAt DESC');
    }

    public function getSendToBankPending()
    {
        return $this->hasMany(SendToBankStructure::class, ['dataSendToBankId' => 'id'])->where(['status'=>0])->orderBy('createdAt DESC');
    }
    public function getSendToBankProviderSuccess()
    {
        return $this->hasMany(TransactionDepositToBank::class, ['structureId' => 'id'])->where(['statusSendTobank'=>1])->orderBy('createdAt DESC');
    }
    public function getSendToBankProviderPending()
    {
        return $this->hasMany(TransactionDepositToBank::class, ['structureId' => 'id'])->where(['statusSendTobank'=>0])->orderBy('createdAt DESC');
    }
       /**
     * Gets query for [[SalaryMembers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getSalaryMembers()
    {
        return $this->hasMany(SalaryMember::class, ['structureId' => 'id'])->where(['status'=>1])->orderBy('createdAt DESC');
    }  /**
    * Gets query for [[SalaryMembers]].
    *
    * @return \yii\db\ActiveQuery
    */
   public function SumSalaryMembers()
   {
       return $this->hasMany(SalaryMember::class, ['structureId' => 'id'])->where(['status'=>1])->sum('salary');
   }
    /**
     * Gets query for [[TransactionDepositSalaries]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionDepositSalaries()
    {
        return $this->hasMany(TransactionDepositSalary::class, ['structureId' => 'id']);
    }
    public function getTransactionDepositSalariesLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(TransactionDepositSalary::class, ['structureId' => 'id'])->where(
                                                                                                [
                                                                                                    'status'=>PayerTontine::PAYMENT_STATUS_PENDING,
                                                                                                    'usedAfterSendToBank'=>0
                                                                                                ])
                                                                                        ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                        ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                        ->orderBy("createdAt  DESC");
    }
    /**
     * Gets query for [[Members]].
     *
     * @return \yii\db\ActiveQuery
    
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
     * Gets query for [[ParentStructure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParentStructure()
    {
        return $this->hasOne(Associations::class, ['id' => 'parentStructureId']);
    }
    /**
     * Gets query for [[Tontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getChildrenAgence()
    {
        return $this->hasMany(Associations::class, ['parentStructureId' => 'id'])->where(['status'=>self::STATUS_VALIDATE]);
    }
    /**
     * Gets query for [[Tontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontines()
    {
        return $this->hasMany(Tontines::class, ['associationId' => 'id'])
        ->where([
            'status'=>Tontines::STATUS_VALIDATE,
            'is_tontine'=>0
            ])
        ->orWhere([
            'status'=>Tontines::STATUS_CLOSE,
            'is_tontine'=>0
        ]);
    }
    public function getTontinesWithStats()
    {
        return $this->hasMany(Tontines::class, ['associationId' => 'id'])
        ->where([
            'status'=>Tontines::STATUS_VALIDATE,
            ])
        ->orWhere([
            'status'=>Tontines::STATUS_CLOSE,
        ]);
    }

    /*
        JUST FOR SUBSTRUCTURE DATAS 
    */
    /**
     * Gets query for [[PayerTontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontinesUsed()
    {
        return $this->hasMany(PayerTontine::class, ['baseStructureId' => 'id'])->where(
                                                                                        [
                                                                                            'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                            'gold'=>1,
                                                                                            'statusProduct'=>0
                                                                                        ]
                                                                                    )->orderBy('createdAt DESC');
    }
    public function getPayerTontinesLoans()
    {
        return $this->hasMany(PayerTontine::class, ['associationId' => 'id'])->where(
                                                                                        [
                                                                                            'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                            'gold'=>1,
                                                                                            'statusProduct'=>0
                                                                                        ]
                                                                                    )->orderBy('createdAt DESC');
    }

    public function getPayerTontinesReady()
    {
        return $this->hasMany(PayerTontine::class, ['baseStructureId' => 'id'])->where(
                                                                                        [
                                                                                            'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                            'gold'=>1,
                                                                                            'statusProduct'=>1
                                                                                        ]
                                                                                    )->orderBy('createdAt DESC');
    }

    public function getPayerTontinesNotReady()
    {
        return $this->hasMany(PayerTontine::class, ['baseStructureId' => 'id'])->where(
                                                                                        [
                                                                                            'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                            'gold'=>0,
                                                                                            'goldToken'=>null,
                                                                                            'statusProduct'=>1
                                                                                        ]
                                                                                    )->orderBy('memberId, createdAt DESC');
    }
    

    /*
        FOR PRINCIPALE STRUCTURE 
    */


   /**
    * Gets query for [[Tontines]].
    *
    * @return \yii\db\ActiveQuery
    */
   public function getTontinesPending()
   {
       return $this->hasMany(Tontines::class, ['associationId' => 'id'])->where(['status'=>Tontines::STATUS_PENDING]);
   }
   /**
    * Gets query for [[Tontines]].
    *
    * @return \yii\db\ActiveQuery
    */
   public function getTontinesClose()
   {
       return $this->hasMany(Tontines::class, ['associationId' => 'id'])->where(['status'=>Tontines::STATUS_CLOSE]);
   }
   public function projetsCloseUserCurrent()
   {
       $datas = [];
        $models = $this->hasMany(Tontines::class, ['associationId' => 'id'])
                            ->where(['status'=>Tontines::STATUS_CLOSE])->all();
        if($models == null){
            return [];
        }
       foreach($models as $value){
    
           if($value->allPeopleSee == 0 && MemberProjet::ifMember(Yii::$app->user->id,$value->id,1)){ // a revoir pour le memberPlace reel
                $datas[] = $value ;
           }elseif($value->allPeopleSee == 1){
                $datas[] = $value ;
           }
       }
       return $datas ;
   }
    public  function getStats(){
        $totalGlobal = 0 ;
        $totalMOMOGlobal = 0 ;
        $totalOMGlobal = 0 ;
        $totalSendToBank = 0;
        $lastSend = null;
        $tontines =  $this->getTontinesWithStats()->all();

        foreach ($tontines as $value) {
            $totalGlobal = $totalGlobal + $value->getTotalTransactAmount();
            $totalMOMOGlobal = $totalMOMOGlobal + $value->TotalTransactAmountProvider(PayerTontine::PROVIDER_MOMO);
            $totalOMGlobal = $totalOMGlobal + $value->TotalTransactAmountProvider(PayerTontine::PROVIDER_OM);
        }
        $sendToBank = $this->getSendToBankSuccess()->all();
        foreach($sendToBank as $value){
            $totalSendToBank =  $totalSendToBank + $value->amount ;
            $lastSend = $value ;
        }
        return [
            'globalPayment'=>$totalGlobal,
            'OMPayement'=>$totalOMGlobal,
            'MOMOPayment'=>$totalMOMOGlobal,
            'SendTobank'=>[
                'totalAmountSendTobank'=>$totalSendToBank,
                'lastSendToBank'=>$lastSend
            ]
        ];
    }

    public  function statsTransactionsAmountSendToBankLimitDate($date_start_recent, $date_end_recent){
        $transactionsOM = 0 ;
        $transactionsMOMO = 0 ;
        $amountsMOMO = 0 ;
        $amountsOM = 0 ;
        $projets =  $this->getTontines()->all();

        foreach ($projets as $value) {
             $transactionsProject = $value->getPayerTontinesSendBankOkLimitDate($date_start_recent, $date_end_recent)->all();
             
            foreach ($transactionsProject as $valueTransaction) {
                if($valueTransaction->provider == PayerTontine::PROVIDER_MOMO){
                    $transactionsMOMO++;
                    $amountsMOMO = $amountsMOMO + $valueTransaction->amount ;
                }elseif($valueTransaction->provider == PayerTontine::PROVIDER_OM){
                    $transactionsOM++;
                    $amountsOM = $amountsOM + $valueTransaction->amount ;
                }
                
            }
        }
        return  [
            'Transactions'=>[
                'TotalTransactions'=>$transactionsOM + $transactionsMOMO, 
                'TransactionsOM'=>$transactionsOM,
                'TransactionsMOMO'=>$transactionsMOMO,
            ],
            'Amounts'=>[
                'TotalAmount'=>$amountsOM + $amountsMOMO, 
                'AmountOM'=>$amountsOM,
                'AmountMOMO'=>$amountsMOMO,
            ],
        ];
    }
    
    public  function statsTransactionsAmountNoSendToBankLimitDate($date_start_recent, $date_end_recent){
        $transactionsOM = 0 ;
        $transactionsMOMO = 0 ;
        $amountsMOMO = 0 ;
        $amountsOM = 0 ;
        $tontines =  $this->getTontines()->all();

        foreach ($tontines as $value) {
             $transactionsProject = $value->getPayerTontinesSendBankNoLimitDate($date_start_recent, $date_end_recent)->all();
            
             // Transactions paiements
            foreach ($transactionsProject as $valueTransaction) {
                if($valueTransaction->provider == PayerTontine::PROVIDER_MOMO){
                    $transactionsMOMO++;
                    $amountsMOMO = $amountsMOMO + $valueTransaction->amount ;
                }elseif($valueTransaction->provider == PayerTontine::PROVIDER_OM){
                    $transactionsOM++;
                    $amountsOM = $amountsOM + $valueTransaction->amount ;
                }
                
            }
           
        }
         // Transaction Positionned loans 
         $transactionsLoans = $this->getTransactionDepositLoansLimitDate($date_start_recent, $date_end_recent)->sum('amount');

         // Transaction positionned Salary
         $transactionsSalary = $this->getTransactionDepositSalariesLimitDate($date_start_recent, $date_end_recent)->sum('amount');

        return  [
            'Transactions'=>[
                'TransactionsOM'=>$transactionsOM,
                'TransactionsMOMO'=>$transactionsMOMO,
                'TotalTransactions'=>$transactionsOM + $transactionsMOMO
            ],
            'depenses'=>[
                'depositLoans'=>$transactionsLoans ,
                'depositSalary'=>$transactionsSalary 
            ],
            'Amounts'=>[
                'AmountOM'=>$amountsOM,
                'AmountMOMO'=>$amountsMOMO,
                'TotalAmount'=>$amountsOM + $amountsMOMO - $transactionsLoans - $transactionsSalary 
            ],
        ];
    }

    public  function statsAmountSendToBank(){
        $totalGlobal = 0 ;
        $totalMOMO = 0 ;
        $totalOM = 0 ;
        $projets =  $this->getTontines()->all();

        foreach ($projets as $value) {
            $totalGlobal = $totalGlobal + $value->get();
        }
        return ['totalGlobal'=>$totalGlobal,'OMPayement'=>$totalOM,'MOMOPayment'=>$totalMOMO];
    }
    public  function amountNoSendToBank(){
        $totalGlobal = 0 ;
        $tontines =  $this->getTontines()->all();
        foreach ($tontines as $value) {
            $totalGlobal = $totalGlobal + $value->TotalTransactAmountNoSendBank();
        }
        return $totalGlobal;
    }
    public  function getTransactionsSendToBank(){
        $transactionsProject = [];
        $projets =  $this->getTontines()->all();

        foreach ($projets as $value) {
             $transactionsProject [] = $value->getPayerTontinesSendBankOk();
             
        }
        return $transactionsProject ;
    }
    
    public  function getTransactionsSendToBankLimitDate($date_start_recent, $date_end_recent){
        $transactionsProject = [];
        $projets =  $this->getTontines()->all();

        foreach ($projets as $value) {
             //$transactionsProject [] = $value->getPayerTontinesSendBankOkLimitDate($date_start_recent, $date_end_recent);
             $transactions = $value->getPayerTontinesSendBankOkLimitDate($date_start_recent, $date_end_recent)->all();

            foreach ($transactions as $value1) {
                $transactionsProject [] = $value1;
            }
        }
        return $transactionsProject;
    }
    
    public  function getTransactionsNoSendToBank(){
        $transactionsProject = [];
        $projets =  $this->getTontines()->all();
        foreach ($projets as $value) {
             $transactionsProject [] = $value->getPayerTontinesSendBankNo();
        }
        return $transactionsProject;
    }

    public  function getTransactionsNoSendToBankLimitDate($date_start_recent, $date_end_recent){
        $transactionsProject = [];
        $projets =  $this->getTontines()->all();

        foreach ($projets as $value) {
             $transactions = $value->getPayerTontinesSendBankNoLimitDate($date_start_recent, $date_end_recent)->all();

            foreach ($transactions as $value1) {
                $transactionsProject [] = $value1;
            }
        }
        return $transactionsProject;
    }
    
    /**
     * Gets query for [[WantToPayReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWantToPayReceiveTontines()
    {
        return $this->hasMany(WantToPayReceiveTontine::class, ['parentStructureId' => 'id']);
    }

    /**
     * Gets query for [[WantToPayReceiveTontines0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWantToPayReceiveTontines0()
    {
        return $this->hasMany(WantToPayReceiveTontine::class, ['associationId' => 'id']);
    }
    /**
     * Gets query for [[TransactionDepositLoans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionDepositLoans()
    {
        return $this->hasMany(TransactionDepositLoans::class, ['structureId' => 'id']);
    }
    public function getTransactionDepositLoansLimitDate($date_start_recent, $date_end_recent)
    {
        return $this->hasMany(TransactionDepositLoans::class, ['structureId' => 'id'])->where(
                                                                                            [
                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_PENDING,
                                                                                                'usedAfterSendToBank'=>0,
                                                                                               
                                                                                            ])
                                                                                    ->andFilterWhere(['>=', 'createdAt', $date_start_recent])
                                                                                    ->andFilterWhere(['<=', 'createdAt', $date_end_recent])
                                                                                    ->orderBy("createdAt  DESC");
    }
    public function commissionsMcoti(){
        $commissions = 0 ;
        $transactionsOM = 0 ;
        $transactionsMOMO = 0 ;
        $amountOM = 0 ;
        $amountMOMO = 0 ;
        $projets = $this->getTontines()->all();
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
        $projets = $this->getTontines()->all();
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

    public function countNoteActivities()
    {
        $tontine = $this->getTontines()->all();
        $count = 0 ;

        foreach($tontine as $value){
            $count = $count + $value->countNoteActivities();
        }
        return $count ;
    }

    public static function search($key,$category) {
        $result = [];
        // association
        $query = "SELECT * FROM ". Associations::tableName()." where catgoryDocumentId=".$category." and name LIKE :key  ORDER BY name ASC LIMIT ".Yii::getAlias('@LimitResultSearch');
        return  Associations::findBySql($query, [':key' =>'%'.$key.'%']);
    }

    public function getSoldeLoans(){
        $sa_number = '';
        if($this && sizeof($this->personneInBankSystems) > 0 )
            $sa_number = $this->personneInBankSystems[0]['number_saving_account'];
        $saService = new CompteEpargneService();
        return $sa_number != '' ? $saService->stats($sa_number)['data']['global']['balance'] : 0;
        //get all payment loans plus get all deposit 
        $collectionPaymentStandardProject = 0 ;
        $feeTransactionDepositSalaryRequest = 0 ;
        $feeTransactionDepositLoansRequest = 0 ;
        $projets = $this->getTontines()->all(); // tous les projet de cette structurestape de creation d
       foreach ($projets as $value) {
            $collectionPaymentStandardProject = $collectionPaymentStandardProject + (integer)$value->getPayerTontinesAll()->sum('amount');
        }
        $sendTobankAmount = (integer)$this->getSendToBankSuccess()->sum('amount');
        $sendTobankAmountProvider = (integer)$this->getSendToBankProviderSuccess()->sum('amount'); 
        $feeSendTobankAmountProvider = (integer)$this->getSendToBankProviderSuccess()->sum('fee');

        //deposit loans
        $SendDepositLoansAmount = (integer)$this->getTransactionDepositLoans()->sum('amount');
        $feeTransactionDepositLoansRequest =(integer)$this->getTransactionDepositLoans()->sum('fee');
       
        //salary
        $SendDepositSalariesAmount = (integer)$this->getTransactionDepositSalaries()->sum('amount');
        $feeTransactionDepositSalaryRequest = (integer)$this->getTransactionDepositSalaries()->sum('fee');
       
        $debitAll = $SendDepositLoansAmount + $sendTobankAmount + $SendDepositSalariesAmount + $sendTobankAmountProvider + $feeSendTobankAmountProvider + $feeTransactionDepositLoansRequest + $feeTransactionDepositSalaryRequest;
        return $collectionPaymentStandardProject- $debitAll;
    } 
    
    public function statsStructure(){
        //get all payment loans plus get all deposit 
        $PayLoansAmount = 0;
        $projetDepositPaymentAmount =0;
        $collectionPaymentStandardProject = 0 ;
        $feeTransactionDepositSalaryRequest = 0 ;
        $feeTransactionDepositLoansRequest = 0 ;
        $projets = $this->getTontines()->all(); // tous les projet de cette structurestape de creation d
       // $projetDeposit = $this->getTontines()->where(['type'=>])->orderBy('createdAt DESC')->one();
       foreach ($projets as $value) {
               // $amountAvaibleGlobal =  $amountAvaibleGlobal + $value->getPayerTontines()->sum('amountLoans');
            /*if($value->type ==Tontines::TYPE_PROJET_DEPOSIT){
                $projetDepositPaymentAmount = $projetDepositPaymentAmount + (integer)$value->getPayerTontines()->sum('amount');

            }elseif($value->type == null OR $value->type == 0 ){
                $collectionPaymentStandardProject = $collectionPaymentStandardProject + (integer)$value->getPayerTontinesAll()->sum('amount');
            }*/
            $collectionPaymentStandardProject = $collectionPaymentStandardProject + (integer)$value->getPayerTontinesAll()->sum('amount');

        }
        $sendTobankAmount = (integer)$this->getSendToBank()->sum('amount');
        $sendTobankAmountProvider = (integer)$this->getSendToBankProviderSuccess()->sum('amount');
        $sendTobankAmountProviderFee = (integer)$this->getSendToBankProviderSuccess()->sum('fee');
        //deposit loans
        $SendDepositLoansAmount = (integer)$this->getTransactionDepositLoans()->sum('amount');
        $feeTransactionDepositLoansRequest =(integer)$this->getTransactionDepositLoans()->sum('fee');
        $AllTransactionDepositLoansRequest = $this->getTransactionDepositLoans()->all();
        /*foreach ($AllTransactionDepositLoansRequest as $value) {
           // $PayLoansAmount =  $PayLoansAmount + (integer)$value->getPayerTontines()->sum('amountLoans');
            $feeTransactionDepositLoansRequest = $feeTransactionDepositLoansRequest + $value->fee;
        }*/
        //salary
        $SendDepositSalariesAmount = (integer)$this->getTransactionDepositSalaries()->sum('amount');
        $feeTransactionDepositSalaryRequest = (integer)$this->getTransactionDepositSalaries()->sum('fee');
        /*$feeTransactionDepositSalaryRequest = $this->getTransactionDepositSalaries()->all();
        foreach ($AllTransactionDepositSalaryRequest as $value) {
            $feeTransactionDepositSalaryRequest = $feeTransactionDepositSalaryRequest + $value->fee;
        }
        */
        $totalDepositReceive = $PayLoansAmount + $projetDepositPaymentAmount + $collectionPaymentStandardProject;
        $debitAll = $SendDepositLoansAmount + $sendTobankAmount + $sendTobankAmountProvider + $sendTobankAmountProviderFee + $SendDepositSalariesAmount + $feeTransactionDepositLoansRequest + $feeTransactionDepositSalaryRequest;
       return [
        "deposit"=>[
            //"collectionProject"=> $projetDepositPaymentAmount,
            "paycollectionProject"=> $totalDepositReceive,

        ],
        'refund'=>[
            "sendLoandAmount"=> $SendDepositLoansAmount,
            "feeSendLoandAmount"=> $feeTransactionDepositLoansRequest,
            "sendSalaryAmount"=> $SendDepositSalariesAmount,
            "feeSendSalaryAmount"=> $feeTransactionDepositSalaryRequest,
            "sendToBankAmount"=> $sendTobankAmount,
        ],
        "solde"=> $collectionPaymentStandardProject - $debitAll

       ];
    } 
    
    /*public function getStatsLoans(){
        //get all payment loans plus get all deposit 
        $amountAvaibleGlobal = 0;
        $statsLoanDeposit =0;
        $projetDeposit = $this->getTontines()->where(['type'=>Tontines::TYPE_PROJET_DEPOSIT])->orderBy('createdAt DESC')->one();
        if($projetDeposit==null){
            $projetDepositPaymentAmount =0;
        }else{
            $projetDepositPaymentAmount = $projetDeposit->getPayerTontines()->sum('amount');
        }

        $sendTobankAmount = $this->getSendToBank()->sum('amount');
        $TransactionDepositLoans = $this->getTransactionDepositLoans()->all();

        if($TransactionDepositLoans!=null){
            
            foreach ($TransactionDepositLoans as $value) {
                $statsLoanDeposit =  $amountAvaibleGlobal + $value->getPayerTontines()->sum('amount');
                
            }
        }
        
        $totalDeposit = $statsLoanDeposit + $projetDepositPaymentAmount;
        
       return [
        'Deposit'=>$projetDepositPaymentAmount,
        'CollectionLoans'=>  $statsLoanDeposit,
        'Refund'=> $sendTobankAmount,
        'solde'=>$totalDeposit - $sendTobankAmount
       ];
         
    }*/
    
    public function getStatsLoans(){
        //get all payment loans plus get all deposit 
        $amountAvaibleGlobal = 0;
        $projetDepositPaymentAmount =0;
        $projetDeposit = $this->getTontines()->where(['type'=>Tontines::TYPE_PROJET_DEPOSIT])->orderBy('createdAt DESC')->one();
        if($projetDeposit){
            $projetDepositPaymentAmount = $projetDeposit->getPayerTontines()->sum('amount');

        }
        $sendTobankAmount = $this->getSendToBank()->sum('amount');

        $TransactionDepositLoans = $this->getTransactionDepositLoans();
        $SendDepositLoansAmount = $this->getTransactionDepositLoans()->sum('amount');
        $SendDepositSalariesAmount = $this->getTransactionDepositSalaries()->sum('amount');
        $AllTransactionDepositLoansRequest = $this->getTransactionDepositLoans()->all();
        foreach ($AllTransactionDepositLoansRequest as $value) {
            $amountAvaibleGlobal =  $amountAvaibleGlobal + $value->getPayerTontines()->sum('amount');
            
        }
        $totalDeposit = $amountAvaibleGlobal + $projetDepositPaymentAmount;
        $debitAll = $SendDepositLoansAmount + $sendTobankAmount + $SendDepositSalariesAmount;
        // get all refun 
        //Make soustraction 
       return [
        'Deposit'=>$projetDepositPaymentAmount,
        'CollectionLoans'=>  $amountAvaibleGlobal,
        'DepositLoans'=>  $SendDepositLoansAmount,
        'DepositSalaries'=>  $SendDepositSalariesAmount,
        'Refund'=> $sendTobankAmount,
        'solde'=>$totalDeposit - $sendTobankAmount
       ];
         
    }
    static function getCodeCashById($id){
        return Self::findOne(['id'=>$id])->codeCash;
    }
    public function getCodeCash()
    {     
        if($this->description== null){
            $this->description = $this->name ;
        }
        $curl = new curl\Curl();
        $params = [
            'name' => (string)$this->name,
            'description' => (string)$this->description,
        ];
        //return $params ;
        //return 'Bearer '.$dataToken['access_token'];
        $data = $curl->setRequestBody(json_encode($params))->setHeaders([
            'Accept: */*',
            'Content-Type' => 'application/json',
            'x-auth-key'=> Yii::getAlias('@customerKeyDisbursement')
        ])->post(Yii::getAlias('@createCategorieByKey'));
            
        $requestPayment = json_decode($data, true);
        if(isset($requestPayment['data']['id'])){
            $this->codeCash = $requestPayment['data']['id'];
            return true ;
        }else{
            return false ;
        } 
    }
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $this->status = 0;
            $this->code = StringManager::setToken();

        }else{
            $this->updatedAt = DateManager::dateNowDateTime();
            // create from cash cashtoken and initialize it $codeCash attribut
        }

        return true;
    }
}
