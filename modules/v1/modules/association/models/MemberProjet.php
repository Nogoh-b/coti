<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\modules\epargne\models\DataBankOperator;
use app\modules\v1\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "member_projet".
 *
 * @property int $memberId
 * @property int $projetId
 * @property int $stepTonineId 
 * @property int $status 
 * @property int $clause 
 * @property int $orderMember 
 * @property string $createdAt 
 * @property string $dateValidateClause
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property Tontines $projet 
 */
class MemberProjet extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'member_projet';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['memberId', 'projetId'], 'required'],
            [['memberId', 'projetId', 'status','orderMember','clause'], 'integer'],
            [['createdAt', 'updatedAt','dateValidateClause'], 'safe'],
            [['memberId', 'projetId'], 'unique', 'targetAttribute' => ['memberId', 'projetId']],
            [['memberId'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['memberId' => 'id']],
            [['projetId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['projetId' => 'id']],
        ];
    }
    public function fields()
    {

        $fields = parent::fields();
        unset(
            $fields['memberId'],
            $fields['externPayId'],
            $fields['amount'],
            $fields['statusProduct']
        );
        return $fields + [
            'member' => function ($model) {
                return $model->member;
            },
            'dataOperator'=>function ($model) {
                return $model->member->getDataBankOperatorSuccess()->all();
            },
            'stats' => function ($model) {
                return $model->projet->totalAmountMemberCotisationCurrent($model->memberId);
            }
        ];
    }
    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'memberId' => 'Member ID',
            'projetId' => 'Projet ID',
            'statut' => 'Statut',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getMember()
    {
        return $this->hasOne(Personne::class, ['id' => 'memberId']);
    }

    /**
     * Gets query for [[Projet]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getProjet()
    {
        return $this->hasOne(Tontines::class, ['id' => 'projetId']);
    }
   
    static function memberExist($memberId,$projetId){
        return self::findOne(['memberId'=>$memberId,'projetId'=>$projetId]) != null ? true : false ;
    }
    static function memberExistValidate($memberId,$projetId){
        return self::findOne(['memberId'=>$memberId,'projetId'=>$projetId,'status'=>1]);
    }
    static function ifMember($memberId,$projetId){
        return self::findOne(['memberId'=>$memberId,'projetId'=>$projetId,'status'=>1]) != null ? true : false ;
    }
    
    static function desableMember($memberId,$projetId){
        $model = self::findOne(['memberId'=>$memberId,'projetId'=>$projetId]);
        if($model != null){
             $model->status = 0 ;
             $model->clause = 0 ;
             return $model->save() ? true : false ;
        }
        return false ; 
     }
     static function setOrderNewMember($model){
        $lastMember = self::getLastMemberCanReceive($model->projetId);
        if($lastMember != null){
            $model->orderMember = $lastMember->orderMember + 1;
        }else{
            $model->orderMember =1 ;
        }
        return $model;
     }
    static function enableMember($memberId,$projetId){
       $model = self::findOne(['memberId'=>$memberId,'projetId'=>$projetId]);
       if($model != null and $model->status != 1){
            $model->status = 1 ;
            /*$lastMember = self::getLastMemberCanReceive($projetId);
            if($lastMember != null){
                $model->orderMember = $lastMember->orderMember + 1;
            }else{
                $model->orderMember =1 ;
            }*/
            $model = self::setOrderNewMember($model);
            return $model->save(false) ? true : false ;
       }
       return false ; 
    }

    static function setManyMember($projet,$dataIds){
        foreach ($dataIds as $value){
            if(Personne::findOne(['id'=>$value]) !=null){

                if(self::memberExist($value,$projet->id)){
                    self::enableMember($value,$projet->id);
                }else{
                    $model = new MemberProjet();
                    $model->memberId = $value ;
                    $model->projetId = $projet->id ;
                    $model = self::setOrderNewMember($model);
                    $model->save(false);
                }
            }
        }
        Tontines::SetPrivateMember($projet);
        return true ; 
    }
    static function setMember($projet,$memberId){
            if(Personne::findOne(['id'=>$memberId]) !=null){

                if(self::memberExist($memberId,$projet->id)){
                    self::enableMember($memberId,$projet->id);
                }else{
                    $model = new MemberProjet();
                    $model->memberId = $memberId ;
                    $model->projetId = $projet->id ;
                    $model->save(false);
                }
            }
        Tontines::SetPrivateMember($projet);
        return true ; 
    }
    static function getData($tontineId, $memberId){
        return self::findOne(['memberId'=>$memberId,'projetId'=>$tontineId,'status'=>1]);
    }

    static function permutationMemberOrder($tontineId,$memberId1, $memberId2){
        
        $memberTontine1 = self::getData($tontineId,$memberId1);
        $memberTontine2 = self::getData($tontineId,$memberId2);
        $auxOrder = $memberTontine1->orderMember ;
        $memberTontine1->orderMember =  $memberTontine2->orderMember;
        $memberTontine2->orderMember =  $auxOrder;
        //save permutation order
        $memberTontine2->save(false);
        $memberTontine1->save(false);

        return true ;
    }
    static function getNextMemberCanReceive($tontineId,$amount){
        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember ASC")->all();
        $modelActiveStep = StepTontine::getEndModel($tontineId);
        if($modelActiveStep != null){

            foreach($modelsMembers as $value){
                if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id) == null){
                    return [
                        'member'=>$value->member,
                        'order'=>$value->orderMember,
                        'dataBank'=>DataBankOperator::getAllByMember($value->memberId,$amount),
                        'step'=>$modelActiveStep
                    ];
                }
            }
        }
        return null ;
        
    }
    static function getDataBankMemberCanReceive($memberId,$amount){
       return  DataBankOperator::getAllByMember($memberId,$amount);
        
    }

    static function getNextManyMemberCanReceive($tontineId,$orderMember){

        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember ASC")->all();
        $modelActiveStep = StepTontine::getEndModel($tontineId);
        if($modelActiveStep != null){
            $datas = [];
            $cpt = 0 ;
            foreach($modelsMembers as $value){
                if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id,$orderMember) == null){
                    $cpt ++ ;
                    $datas[] = [
                        'member'=>$value->member,
                        'order'=>$value->orderMember,
                       // 'dataBank'=>DataBankOperator::getAllByMember($value->memberId,$amount),
                        'step'=>$modelActiveStep
                    ];
                }
                if($cpt ==  $modelActiveStep->numberByRound){
                    return $datas ;
                }
            }
        
        }
        return null ;
        
    }
    static function getMemberCanReceive($tontineId,$orderMember){

        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember ASC")->all();
        $modelActiveStep = StepTontine::getEndModel($tontineId);
        if($modelActiveStep != null){
            $datas = [];
            $cpt = 0 ;
            foreach($modelsMembers as $value){
                if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id,$orderMember) == null){
                    $cpt ++ ;
                    $datas[] = [
                        'member'=>$value->member->id,
                        'step'=>$modelActiveStep
                    ];
                }
                if($cpt ==  $modelActiveStep->numberByRound){
                    return $datas ;
                }
            }
        
        }
        return null ;
        
    }
    static function getNextOrderMember($tontineId){

        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember ASC")->all();
        $modelActiveStep = StepTontine::getEndModel($tontineId);
        if($modelActiveStep != null){
            $datas = [];
            $cpt = 0 ;
            foreach($modelsMembers as $value){
                if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id) == null){
                    
                    return $value->orderMember;
                }
            }
        
        }
        return null ;
        
    }


    static function getLastMemberCanReceive($tontineId){
        return self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember DESC")->limit(1)->one();
        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember DESC")->all();
         if($modelsMembers != null){
            foreach($modelsMembers as $value){
                if($value->orderMember != null){
                    return $value;
                }
            }

         }
         return null ;
        
    }    
    static function getLastManyMemberCanReceive($tontineId,$orderMember){
        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId,'orderMember'=>$orderMember])->orderBy("orderMember DESC")->all();
         if($modelsMembers != null){
            $cpt = 0 ;
            $datas = [];
            foreach($modelsMembers as $value){
                if($value->orderMember != null){
                     $cpt ++ ;
                }
            }
            return $cpt;

         }
         return null ;
        
    }
    static function getNextMember($tontineId){
        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember ASC")->all();
        if( $modelsMembers==null){
            return null ;
        }
        $modelActiveStep = StepTontine::getEndModel($tontineId);

        if($modelActiveStep == null){
            return null ;
        }
        foreach($modelsMembers as $value){
            if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id) == null){
                return $value->member ;
            }
        }
        return null ;
        
    }
    public function setOrderIsNewMember(){
        $modelActiveStep = StepTontine::getEndModel($this->projetId);
        //if($modelActiveStep->numberByRound >1){
            // verify if current steptontine have many payment by round
            // if it is ok, set the group order members
            // get the last group member orders
            $orderCurrent =  self::getNextOrderMember($this->projetId);
            $lastCountMember = self::getLastManyMemberCanReceive($this->projetId,$orderCurrent);

            if($orderCurrent != null and $lastCountMember < $modelActiveStep->numberByRound){
                $this->orderMember = $orderCurrent ;
            }elseif($orderCurrent != null and $lastCountMember == $modelActiveStep->numberByRound){
                $this->orderMember = $orderCurrent + 1 ;
            }elseif($orderCurrent==null){
                $this->orderMember = 1;
            }

       /* }else{ 
            // It is just one round in this active step
            $lastMember = self::getLastMemberCanReceive($this->projetId);
            if($lastMember != null){
                $this->orderMember = $lastMember->orderMember + 1;
            }else{
                $this->orderMember =1 ;
            }
        }*/
    }
   /* public function beforeValidate()
    {
        if(self::ifMember($this->memberId,$this->projetId)){
            return true ;
        }
        return true ;
    }*/
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            $this->setOrderIsNewMember();
            $this->createdAt = DateManager::dateNowDateTime();
            
        } else {
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
}
