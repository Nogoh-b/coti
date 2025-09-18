<?php

namespace app\modules\v2\modules\member\models;


use app\components\DateManager;
use app\components\StringManager;
use app\modules\v2\modules\account\models\Image;
use app\modules\v2\modules\association\models\AssociationMembers;
use app\modules\v2\modules\association\models\Associations;
use app\modules\v2\modules\association\models\PayerTontine;
use app\modules\v2\modules\association\models\ProjetActiviteStructure;
use app\modules\v2\modules\association\models\Tontines;
use app\modules\v2\modules\epargne\models\PayerEpargne;
use app\modules\v2\modules\epargne\models\EpargneMember;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
use app\modules\v2\modules\account\models\User;
use app\modules\v2\modules\admin\models\Documents;
use app\modules\v2\modules\association\models\MemberProjet;
use app\modules\v2\modules\association\models\NotationProjetActivities;
use app\modules\v2\modules\association\models\PayerReceiveTontine;
use app\modules\v2\modules\association\models\WantToPayReceiveTontine;
use app\modules\v2\modules\business\models\LocationProductSend;
use app\modules\v2\modules\business\models\MemberValidatorProduct;
use app\modules\v2\modules\epargne\models\DataBankOperator;
use app\modules\v2\modules\epargne\models\DocumentEpargne;
use app\modules\v2\modules\loans\models\TransactionDepositLoans;
use app\modules\v2\modules\location\models\Country;
use app\modules\v2\modules\wallet\models\Wallet;
use app\modules\v2\modules\epargne\models\BankSystem;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
use Yii;

/**
 * This is the model class for table "personne".
 *
 * @property int $id 
 * @property int $countryId
 * @property string|null $birth_day
 * @property string|null $name
 * @property string|null $birth_day
 * @property string|null $gender
 * @property string|null $codeParrain
 * @property string|null $residence
 * @property string|null $phone1
 * @property string|null $phone2
 * @property string $createdAt
 * @property string|null $updatedAt
 * @property string|null $deletedAt
 * 
 * * @property AssociationMembers[] $associationMembers
 * @property Associations[] $associations
 * @property DocumentEpargne[] $documentEpargnes
 * @property Documents[] $documents
 * @property DocumentKyc[] $pendingDocs
 * @property EpargneMember $epargneMember
 * @property User $user
 * @property LocationProductSend[] $locationProductSends
 * @property MemberValidatorProduct[] $memberValidatorProducts
 * @property Personne[] $memberFiols
 * @property Personne[] $memberParrains
 * @property MemberProjet[] $memberProjets
 * @property Parrainage $parrainage
 * @property Parrainage[] $parrainages
 * @property PayerEpargne[] $payerEpargnes
 * @property PayerReceiveTontine[] $payerReceiveTontines
 * @property PayerTontine[] $payerTontines
 * @property PayerTontine[] $validateProduct
 * @property ProjetEpargne[] $projets
 * @property BankSystem[] $bank_systems
 * @property SendToBank[] $sendToBank
 * @property NotationProjetActivities[] $notationProjetActivities
 * @property ProjetActiviteStructure[] $projetActiviteStructures
 * @property ProjetActiviteStructure[] $projetActivities
//  * @property DataBankOperator[] $dataBankOperators
 * @property TransactionDepositLoans[] $transactionDepositLoans
 * @property Wallet[] $wallets
 * @property WantToPayReceiveTontine[] $wantToPayReceiveTontines
 */
class Personne extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'personne';
    }

    /** @var EpargneTransactionService */
    private $txService;

    public function init()
    {
        parent::init();
        $this->txService = new EpargneTransactionService();
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id','first_name', 'name', 'gender', 'phone1'], 'required'],
            [['id','countryId'], 'integer'],
            [['birth_day', 'createdAt', 'updatedAt', 'deletedAt'], 'safe'],
            [['first_name', 'name', 'gender','code','codeParrain', 'residence'], 'string', 'max' => 255],
            [[ 'phone1', 'phone2'], 'string', 'max' => 50],
            [['id'], 'unique'],
            //[['phone1'], 'unique'],
            //[['phone2'], 'unique'],
            [['id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['id' => 'id']],
            [['countryId'], 'exist', 'skipOnError' => true, 'targetClass' => Country::class, 'targetAttribute' => ['countryId' => 'id']],
        ];
    }
    public function fields() {

        $fields=parent::fields();

        // Ajoute "pendingDocs" à la sortie JSON (évite N+1 grâce au with() dans l’action)
    $fields['pendingDocs'] = function ($model) {
        // Évite les requêtes surprises + boucles
        if (!$model->isRelationPopulated('pendingDocs')) {
            return [];
        }
        // Ne renvoie que les champs utiles (pas de blobs, pas de relations)
        return array_map(function ($d) {
            return [
                'id'         => (int)$d->id,
                'personneId' => (int)$d->personneId,
                'type'       => $d->type,
                'status'     => (int)$d->status,
                'created_at' => $d->created_at,
            ];
        }, $model->pendingDocs);
    };
        //$amountEpargne = $this->getTotalTransactAmountProviderEpargne();
        return $fields +[
            
            'mail'=>function ($model) {
                return $model->user->email ;
            },
            'associations'=>function ($model) {
                //return $model->getAssociationsName() ;
                return null;
            },
            /*'tontines'=>function ($model) {
                return $model->tontines ;
            },*/
            'is_fiol'=>function ($model) {
                return $model->parrain ;
            },

            'count_transaction'=>function ($model) {
                return  $model->getPayerTontines()->count() ;
            },
            
            'countParrainage'=>function($model){
                if(Yii::$app->user->isGuest){
                    return null; 
                }
                if(Yii::$app->user->identity->role==User::TYPE_ACCOUNT_PERSON){
                    return [
                        'members'=>Yii::$app->user->identity->personne->getMemberParrain()->count(),
                        'association'=>Yii::$app->user->identity->personne->getAssociationParrain()->count(),
                        'memberAssociation'=>Yii::$app->user->identity->personne->getMemberParrainAssociation()->count()
                    ];
                    
                }elseif(Yii::$app->user->identity->role==User::TYPE_ACCOUNT_ADMIN OR Yii::$app->user->identity->role==User::TYPE_ACCOUNT_SUPER_ADMIN){
                    
                    return [
                        'members'=>$model->getMemberParrain()->count(),
                        'association'=>$model->getAssociationParrain()->count(),
                        'memberAssociation'=>$model->getMemberParrainAssociation()->count()
                    ];
                }else{
                    return null ;
                }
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
            'validatorMember'=>function ($model) {
                $data = $model->getMemberValidatorProduct()->one() ;
                if($data != null){
                    
                    return [
                        'centerValidator'=>$model->memberValidatorProducts->locationProductSend,
                        'statsValidate'=>[
                            'transations'=>1,
                            'amount'=>1200
                        ],
                        'statsPending'=>[
                            'transations'=>1,
                            'amount'=>1200
                        ]
                    ];

                }
                return null ;
            },
            'epargne'=>function ($model) {
                return [
                    'count_transaction'=>0, 
                    'montant_total'=>0,
                    'montant_total_momo'=>0,
                    'montant_total_om'=>0,
                    'montant_total_send_to_bank'=>0,
                    'solde_disponible'=>0

                ];
            },
            'image_logo' => function ($model) {
                return $model->user->getImagesFormat(Image::TYPE_IMAGE_LOGO) ;
            },
            'image_banner' => function ($model) {
                return $model->user->getImagesFormat(Image::TYPE_IMAGE_BANNER) ;
            },
            'Url' =>function(){
                return [
                    'Base'=> Yii::getAlias('@PathFilesOutSend'),
                    'PartialLogo' =>Yii::getAlias('@PathLogo')
                ] ;
            },
            'stats_projects' => function ($model) {
                // return ProjetEpargne::getStats($model->id, EpargneTransactionService::BUY_SAVING_PROJECT, null,null) ;
            },
            'bank_systems' => function ($model) {
                return $model->personneInBankSystems; 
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
            'firstName' => 'First Name',
            'secondName' => 'Second Name',
            'bornDay' => 'Born Day',
            'gender' => 'Gender',
            'residence' => 'Residence',
            'phone1' => 'Phone1',
            'phone2' => 'Phone2',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
            'deletedAt' => 'Deleted At',
        ];
    }

    /**
     * Gets query for [[DocumentEpargnes]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocumentEpargnes()
    {
        return $this->hasMany(DocumentEpargne::class, ['memberId' => 'id']);
    }
    

    /**
     * Gets query for [[DataBankOperators]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankOperators()
    {
        return  $this->hasMany(DataBankOperator::class, ['memberId' => 1]);
    }
    /**
     * Gets query for [[Documents]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDocuments()
    {
        return $this->hasMany(Documents::class, ['id' => 'documentId'])->viaTable('document_epargne', ['memberId' => 'id']);
    }
    public function getDocumentKyc()
    {
        return $this->hasMany(DocumentKyc::class, ['id' => 'documentId'])->viaTable('document_kyc', ['personneId' => 'id']);
    }
    public function getPendingDocs()
    {
        // Relation de base; le filtrage dynamique se fait dans le with() de l’action
        return $this->hasMany(DocumentKyc::class, ['personneId' => 'id']);
    }

    public function extraFields()
    {
        // Autorise l’expansion de la relation dans la réponse REST
        return array_merge(parent::extraFields(), ['pendingDocs']);
    }
    

    /**
     * Gets query for [[EpargneMember]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getEpargneMember()
    {
        return $this->hasOne(EpargneMember::class, ['memberId' => 'id']);
    }
     /**
     * Gets query for [[LocationProductSends]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getLocationProductSends()
    {
        return $this->hasMany(LocationProductSend::class, ['id' => 'locationProductSendId'])->viaTable(
            'memberValidatorProduct', ['memberId' => 'id',
            function($query) {
                $query->andOnCondition(['status' =>1]);
            }
        ]
        )->limit(1)->one();
    }
       /**
     * Gets query for [[MemberValidatorProducts]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberValidatorProducts()
    {
        return $this->hasMany(MemberValidatorProduct::class, ['memberId' => 'id'])->where(['status' =>1])->limit(1)->one();
    }
    /**
     * Gets query for [[AssociationMembers]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociationMembers()
    {
        return $this->hasMany(AssociationMembers::class, ['memberId' => 'id']);
    }

    /**
     * Gets query for [[Associations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociations()
    {
        return $this->hasMany(Associations::class, ['id' => 'associationId'])->viaTable('association_members', ['memberId' => 'id'],
                                                                                                                                    function($query) {
                                                                                                                                        $query->andOnCondition(['status' =>1]);
                                                                                                                                    })->where(['status'=>Associations::STATUS_VALIDATE]);
    }
    public function getAssociationsName()
    {
        $datas= $this->hasMany(Associations::class, ['id' => 'associationId'])->viaTable('association_members', ['memberId' => 'id',
                                                                                            function($query) {
                                                                                                $query->andOnCondition(['status' =>AssociationMembers::STATUS_VALIDATE]);
                                                                                            }
                                                                                        ])->all();
        $results = [] ;
        foreach ($datas as $value) {
            $results[] = (object) ['id'=>$value->id,'name'=>$value->name,'members'=>$value->getMembers()->count()];
        }
        return $results ;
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
    /**
     * Gets query for [[MemberFiols]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFiols()
    {
        return $this->hasMany(Personne::class, ['id' => 'memberFiolId'])->viaTable('parrainage', ['memberParrainId' => 'id'], function($query) {
                                                                                                                        $query->andOnCondition(['status' =>Parrainage::STATUS_VALIDATE]);
                                                                                                                    });
    }

     /**
     * Gets query for [[MemberParrains]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParrain($tontineId = null)
    {
        $data = $this->hasMany(Personne::class, ['id' => 'memberParrainId'])->viaTable('parrainage', ['memberFiolId' => 'id'], function($query) {
                                                                                        $query->andOnCondition(['status' =>Parrainage::STATUS_VALIDATE]);
                                                                                    })->limit(1)->one();
        if($data !== NUll){
            return ['id'=>$data->id, 'fullName'=>$data->first_name." ".$data->name] ; 
        }
        return null ;                                                                            
    }
    public function getParrainTontine()
    {
        $data = $this->hasMany(Personne::class, ['id' => 'memberParrainId'])->viaTable('parrainage', ['memberFiolId' => 'id'], function($query) {
                                                                                        $query->andOnCondition(['status' =>Parrainage::STATUS_VALIDATE, ]);
                                                                                    })->limit(1)->one();
        if($data !== NUll){
            return ['id'=>$data->id, 'fullName'=>$data->first_name." ".$data->name] ; 
        }
        return null ;                                                                            
    }
    /**
     * Gets query for [[Parrainage]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function fullName()
    {
        return $this->first_name." ".$this->name;
    }
    /**
     * Gets query for [[Parrainage]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParrainage()
    {
        return $this->hasOne(Parrainage::class, ['memberFiolId' => 'id']);
    }

    /**
     * Gets query for [[Parrainages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getParrainages()
    {
        return $this->hasMany(Parrainage::class, ['memberParrainId' => 'id']);
    }

    /**
     * Gets query for [[Cotisations]].
     *
     * @return \yii\db\ActiveQuery
     */
    /*
    public function getPayerTontines($tontineId=null)
    {
        if($tontineId != null){
            return $this->hasMany(PayerTontine::class, ['memberId' => 'id'])->where(['tontineId'=>$tontineId,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orderBy('createdAt DESC');
        }
        return $this->hasMany(PayerTontine::class, ['memberId' => 'id'])->where(['status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orderBy('createdAt DESC');
    }*/
    
    public function getPayerTontines($tontineId=null)
    {
        if($tontineId != null){
            return $this->hasMany(PayerTontine::class, ['memberId' => 'id'])->where(['tontineId'=>$tontineId,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orWhere(['tontineId'=>$tontineId,'status'=>PayerTontine::PAYMENT_STATUS_PENDING])->orderBy('createdAt DESC');
        }
        return $this->hasMany(PayerTontine::class, ['memberId' => 'id'])->where(['status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orderBy('createdAt DESC');
    }
    public function getPayerTontinesLoans($loansTransactionId)
    {
        return $this->hasMany(PayerTontine::class, ['memberId' => 'id'])->where(['status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,'depositLoansId'=>$loansTransactionId]);
    }
       /**
     * Gets query for [[PayerTontines0]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getValidateByOneThisProduct()
    {
        return $this->hasMany(PayerTontine::class, ['memberValidatorId' => 'id'])->where(['gold'=>1,'statusProduct'=>0,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orderBy('updatedAt DESC'); 
    }
    public function getValidateByOneProduct()
    {
        
        $productValidate = $this->getMemberValidatorProduct()->one() ;

        if($productValidate != null){
            $location = $productValidate->locationProductSendId ;
            return $this->hasMany(PayerTontine::class, ['memberValidatorId' => 'id'])->where(['locationProductSendId'=>$location,'gold'=>1,'statusProduct'=>0,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orderBy('updatedAt DESC'); 
        }else{
            return null;
        }

    }

    public function getPayerTontinesSuccess($tontineId)
    {
        return $this->hasMany(PayerTontine::class, ['memberId' => 'id'])->where(['tontineId'=>$tontineId,'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS])->orderBy('createdAt DESC');

    }
    /**
     * Gets query for [[Parrainages]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetsEpargne()
    {
        return $this->hasMany(ProjetEpargne::class, ['memberId' => 'id']);
    }
    /**
     * Gets query for [[MemberProjets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberProjets()
    {
        return $this->hasMany(MemberProjet::class, ['memberId' => 'id']);
    }
    
    public function getMemberProjetsByPlace($tontineId)
    {
        return $this->hasMany(MemberProjet::class, ['memberId' => 'id'])->where(
            [
                'status'=>1,
                'projetId'=>$tontineId
            ]
        )->orderBy("memberPlace ASC");
    }
      /**
     * Gets query for [[Projets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjets()
    {
        return $this->hasMany(Tontines::class, ['id' => 'projetId'])->viaTable('member_projet', ['memberId' => 'id'], function($query) {
                                                                                    $query->andOnCondition(['status' =>1]);
                                                                                });
    }
    /**
     * Gets query for [[Tontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontines()
    {
        return $this->hasMany(Tontines::class, ['id' => 'tontineId'])->viaTable('payer_tontine', ['memberId' => 'id'], function($query) {
                                                                                    $query->andOnCondition(['status' =>PayerTontine::PAYMENT_STATUS_SUCCESS]);
                                                                                });
    }
    /**
     * Gets query for [[Tontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontinesClose()
    {
        return $this->hasMany(Tontines::class, ['id' => 'tontineId'])->viaTable('payer_tontine', ['memberId' => 'id'], function($query) {
                                                                                    $query->andOnCondition(['status' =>PayerTontine::PAYMENT_STATUS_SUCCESS]);
                                                                                })->where(['status' =>Tontines::STATUS_CLOSE])->orderBy('name DESC');
    }
      /**
     * Gets query for [[PayerReceiveTonines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerReceiveTontines()
    {
        if(isset($_GET['tontineId'])){

            return $this->hasMany(PayerReceiveTontine::class, ['memberId' => 'id'])->where(
                [
                    'status'=>PayerReceiveTontine::PAYMENT_STATUS_SUCCESS,
                    'tontineId'=>$_GET['tontineId']
                ]
            );
        }else{

            return $this->hasMany(PayerReceiveTontine::class, ['memberId' => 'id'])->where(
                [
                    'status'=>PayerReceiveTontine::PAYMENT_STATUS_SUCCESS
                ]
            );
        }
    }
    /**
     * Gets query for [[ProjetEpargne]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetEpargne()
    {
        return $this->hasMany(ProjetEpargne::class, ['memberId' => 'id']);
    }
    /**
     * Gets query for [[DataBankOperator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankOperator()
    {
        return $this->hasMany(DataBankOperator::class, ['memberId' => 'id']);
    }
    /**
     * Gets query for [[DataBankOperator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankOperatorPending()
    {
        return $this->hasMany(DataBankOperator::class, ['memberId' => 'id'])->where(['status'=>0]);
    }
    /**
     * Gets query for [[DataBankOperator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDataBankOperatorSuccess()
    {
        return $this->hasMany(DataBankOperator::class, ['memberId' => 'id'])->where(['status'=>1]);
    }
    /**
     * Gets query for [[Associations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAssociationParrain()
    {
        return $this->hasMany(Associations::class, ['codeParrain' => 'code'])->where(['status'=>1]);
    }
    /**
     * Gets query for [[Associations]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberParrainAssociation()
    {
        
        return $this->hasMany(AssociationMembers::class, ['codeParrain' => 'code'])->where(['status'=>1])->orderBy('createdAt DESC');
    }
    public function getMemberParrainByAssociation($id)
    {
            return $this->hasMany(AssociationMembers::class, ['codeParrain' => 'code'])->where(['status'=>1])->andWhere(['associationId' =>$id])->orderBy('createdAt DESC');
    }
    /**
     * Gets query for [[Personne]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMemberParrain()
    {
        return $this->hasOne(Personne::class, ['codeParrain' => 'code']);
    }
    
    /**
     * Gets query for [[ProjetActiviteStructure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetActivities()
    {
        return $this->hasMany(ProjetActiviteStructure::class, ['memberId' => 'id'])->where(['status' =>1])->orderBy('name DESC');
    }
    /**
     * Gets query for [[ProjetActiviteStructure]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjetActivitiesClose()
    {
        return $this->hasMany(ProjetActiviteStructure::class, ['memberId' => 'id'])->where(['status' =>2])->orderBy('name DESC');
    }

    /**
     * Gets query for [[NotationProjetActivities]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getNotationProjetActivities()
    {
        return $this->hasMany(NotationProjetActivities::class, ['MemberId' => 'id'])->where(['status' =>1])->orderBy('updatedAt DESC');
    }
    public function getMemberValidatorProduct()
    {
        return $this->hasMany(MemberValidatorProduct::class, ['MemberId' => 'id'])->where(['status' =>1])->orderBy('updatedAt DESC');
    }
    /**
    * Gets query for [[ProjetActivities]].
    *
    * @return \yii\db\ActiveQuery
    */
   public function getProjetActivitiesNotation()
   {
       return $this->hasMany(ProjetActiviteStructure::class, ['id' => 'ProjetActivityId'])->viaTable('notation_Projet_Activities', ['MemberId' => 'id'])->orderBy('name DESC');
   }
   /**
   * Gets query for [[ProjetActivities]].
   *
   * @return \yii\db\ActiveQuery
   */
  public function myNotationForOneActivity($activityId)
  {
    return NotationProjetActivities::findOne(['MemberId'=>$this->id,'ProjetActivityId'=>$activityId]) ;
  }
   /**
     * Gets query for [[TransactionDepositLoans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTransactionDepositLoans()
    {
        return $this->hasMany(TransactionDepositLoans::class, ['memberId' => 'id']);
    }

    /**
     * Gets query for [[Wallets]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWallets()
    {
        return $this->hasMany(Wallet::class, ['memberId' => 'id']);
    }

    /**
     * Gets query for [[WantToPayReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWantToPayReceiveTontines()
    {
        return $this->hasMany(WantToPayReceiveTontine::class, ['memberId' => 'id']);
    }
    /**
     *   STATS PROJETS
     */
    public function getTotalTransactAmount(){
        $totalAmount = 0 ;
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value){
            $totalAmount = $totalAmount + $value->amount;
        }
        return $totalAmount;
    }
    public function getTotalTransactAmountProvider($provider){
        $totalAmount = 0 ;
        $models = $this->getPayerTontines()->all();
        foreach ($models as $value)
        {
            if($value->provider == $provider){
                 $totalAmount = $totalAmount + $value->amount;
            }
        }
        return $totalAmount;
    }


    /**
     *   STATS EPARGNE
     */


    public function getTotalTransactAmountEpargne(){
        $totalAmount = 0 ;
        $models = $this->getPayerEpargnes()->all();
        foreach ($models as $value){
            $totalAmount = $totalAmount + $value->amount;
        }
        return $totalAmount;
    }
    public static function search($key) {
        $result = [];
        // personnes
        $query = "SELECT * FROM ". Personne::tableName()." where first_name LIKE :key OR name LIKE :key OR code LIKE :key  ORDER BY name,first_name ASC LIMIT ".Yii::getAlias('@LimitResultSearch');
        return  Personne::findBySql($query, [':key' =>'%'.$key.'%']);
    }
    public static function searchInStructure($key,$structureId) {
        $result = [];
        // personnes
        $query = "SELECT payer_tontine.status,payer_tontine.createdAt,payer_tontine.updatedAt,payer_tontine.reference,payer_tontine.amount, payer_tontine.memberId,payer_tontine.tontineId
                        FROM personne
                        INNER JOIN association_members ON association_members.associationId={$structureId}
                        WHERE association_members.memberId=personne.id 
                        order by personne.name ASC";
        return  Personne::findBySql($query, [':key' =>'%'.$key.'%']);
    }
   /* public function getTotalTransactAmountProviderEpargne(){
        $totalAmountOM = 0 ;
        $totalAmountMOMO = 0 ;
        $models = $this->getPayerEpargnes()->all();
        foreach ($models as $value)
        {
            if($value->provider == PayerEpargne::PROVIDER_OM){
                $totalAmountOM = $totalAmount + $value->amount;
            }elseif($value->provider == PayerEpargne::PROVIDER_MOMO){
                $totalAmountMOMO = $totalAmount + $value->amount;
            }
        }
        return ['OM'=>$totalAmountOM,'MOMO'=>$totalAmountMOMO,'TOTAL'=>$totalAmountOM+$totalAmountMOMO];
    }*/
    public function beforeSave($insert)
    {
        // 
        if($this->isNewRecord){
            $this->createdAt = DateManager::dateNowDateTime();
            $this->code = StringManager::setToken();
        }else{
            $this->updatedAt = DateManager::dateNowDateTime();

        }

        return true;
    }

    public function getPersonneInBankSystems()
    {
        return $this->hasMany(PersonneInBankSystem::class, ['personne_id' => 'id'])
            ->andOnCondition(['actor' => PersonneInBankSystem::ACTOR_PERSONNE])
            ->with('bankSystem') // Charge la relation bankSystem en eager loading
            ->asArray(); // Optionnel : retourne un tableau plutôt qu'un objete
    }




}
