<?php

namespace app\modules\v2\modules\association\models;

use app\components\DateManager;
// use app\modules\v2\modules\epargne\models\DataBankOperator;
use app\modules\v2\modules\member\models\Personne;
use app\modules\v2\modules\member\models\Parrainage;
use app\modules\v2\modules\epargne\models\DataBankOperator;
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
 * @property int $memberPlace
 * @property string $createdAt 
 * @property int $isParent 
 * @property string $dateValidateClause
 * @property string|null $updatedAt
 *
 * @property Personne $member
 * @property Personne[] $childs
 * @property Tontines $projet 
 */
class MemberProjet extends \yii\db\ActiveRecord
{
    const STATUS_MEMBER='member';
    const STATUS_ADMIN='admin';
    const STATUS_PARRAIN='parent';
    const STATUS_CHILD = 'child';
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
            [['memberId', 'projetId', 'status','orderMember','clause', 'isParent'], 'integer'],
            [['memberPlace'], 'integer','max'=>5,'message'=>"memberPlace can't to be more than 5"],
            [['createdAt', 'updatedAt','dateValidateClause'], 'safe'],
            [['memberId', 'projetId','memberPlace'], 'unique', 'targetAttribute' => ['memberId', 'projetId','memberPlace']],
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
            /*'dataOperator'=>function ($model) {
                return $model->member->getDataBankOperatorSuccess()->all();
            },*/

            'stats' => function ($model) {
                return $model->projet->totalAmountMemberCotisationCurrent($model->memberId,$model->memberPlace);
            },
            'fiols' => function ($model) {
                if($this->isParent)
                    return $model->childs;
                return null;

            },
            'parent' => function ($model) {
                if(!$this->isParent)
                    return $model->parent;
                    return null;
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

    public function getChilds()
    {
        return Personne::find()
        ->innerJoin('parrainage', 'parrainage.memberFiolId = personne.id')
        ->where([
            'parrainage.memberParrainId' => $this->memberId,
            'parrainage.tontineId' => $this->projetId,
            'parrainage.status' => 1,
        ])
        ->all();
    }
    public function getParent()
    {
        return Personne::find()
        ->innerJoin('parrainage', 'parrainage.memberFiolId = personne.id')
        ->where([
            'parrainage.memberFiolId' => $this->memberId,
            'parrainage.tontineId' => $this->projetId,
            'parrainage.status' => 1,
        ])
        ->all();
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
    static function ifMember($memberId,$projetId,$memberPlace){
        return self::findOne(['memberId'=>$memberId,'projetId'=>$projetId,'memberPlace'=>$memberPlace,'status'=>1]) != null ? true : false ;
    }
    
    static function desableMember($memberId,$projetId,$memberPlace){
        $model = self::findOne(['memberId'=>$memberId,'projetId'=>$projetId,'memberPlace'=>$memberPlace]);
        if($model != null){
             $model->status = 0 ;
             $model->clause = 0 ;
             //$model->memberPlace = null ;
             if($model->save(false)){
                self::resetMemberStatusInParrainage($memberId);
                    // update memberPlace for all
                   // self::updatePlaceMemberAfterDesable($projetId,$memberId);
                return true ;
             }
        }
        return false ; 
     }

    public static function resetMemberStatusInParrainage($id)
    {
        Yii::$app->db->createCommand()
        ->update('parrainage', 
            ['status' => 0], 
            ['or',
                ['memberParrainId' => $id],
                ['memberFiolId' => $id]
            ])
        ->execute();

    } 
     static function setOrderNewMember($model){
        // $lastMember = self::getLastMemberCanReceive($model->projetId);
        // All validate member in the projet, order by orderMember DESC
        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$model->projetId])->orderBy('orderMember DESC')->limit(1)->one();

        // get the first ithem and incremente ordermember for the new member position (if it is the new ) 

        if($modelsMembers != null){
            $model->orderMember = $modelsMembers->orderMember + 1;
        }else{
            $model->orderMember =1 ;
        }
        return $model;
     }
     static function enableMemberSimple($memberId,$projetId){
        $model = self::findOne(['memberId'=>$memberId,'projetId'=>$projetId]);
        if($model != null and $model->status != 1){
             $model->status = 1 ;
            
             $model = self::setOrderNewMember($model);
             return $model->save(false) ? true : false ;
        }
        return false ; 
     }
     static function enableMember($memberId,$projetId,$memberPlace){
        $model = self::findOne(['memberId'=>$memberId,'projetId'=>$projetId,'memberPlace'=>$memberPlace]);
        if($model != null and $model->status != 1){
             $model->status = 1 ;
            
             $model = self::setOrderNewMember($model);
             return $model->save(false) ? true : false ;
        }
        return false ; 
     }

     static function setManyMember($projet,$dataIds){
        foreach ($dataIds as $value){
            if(Personne::findOne(['id'=>$value]) !=null){

                if(self::memberExist($value,$projet->id)){
                    self::enableMemberSimple($value,$projet->id);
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
    static function setManyMemberNew($projet,$dataIds){
        foreach ($dataIds as $value){
           return self::setMember($projet,$value);
        }
        Tontines::SetPrivateMember($projet);
        return true ; 
    }
    static function getLastPlaceMember($projet,$memberId){
        $models = self::find()->where(['memberId'=>$memberId, 'projetId'=>$projet,'status'=>1])->orderBy('memberPlace DESC')->limit(1)->one();
        return $models->memberPlace;
    }
    static function getAllPlaceMember($projetId,$memberId){
       return self::find()->where(['memberId'=>$memberId, 'projetId'=>$projetId,'status'=>1])->orderBy('memberPlace ASC')->all();
    }
    static function updatePlaceMemberAfterDesable($projetId,$memberId){
       $models= self::getAllPlaceMember($projetId,$memberId);
       if($models!=null){
                $cpt = 0;
            foreach ($models as  $value) {
                $value->memberPlace = $cpt + 1;
                $value->save(false);
            }

       }
       return true;
    }

    static function getCurrentNewMemberAdd($projet,$memberId){

        $modelsMemberCurrent = self::find()->where(['memberId'=>$memberId, 'projetId'=>$projet->id])->orderBy('memberPlace DESC')->all();
        $modelsMemberDesable = [];
        foreach ($modelsMemberCurrent as $value) {
            if($value->status == 0) {
                $value->status = 1;
                $value->clause = 1;
                return $value->save(false);
            }
        }

        $cmptPlace = 0; // compteur du nombre de noms du membre dans la tontine
        foreach ($modelsMemberCurrent as $value) {
            // si 
            if($value->status == 1 AND $cmptPlace==0){
                //premier nom du membre actif 
                $cmptPlace = $value->memberPlace + 1 ; // on prend l'ordre du ce nom et augmente de 1 
            }elseif($value->status == 0 AND $cmptPlace!=0){
                $value->memberPlace = $cmptPlace;
                $value->status = 1;
                $value->clause = 1;
                $value = self::setOrderNewMember($value);
                return $value->save(false);
            }elseif($value->status == 0 AND $cmptPlace==0){
                $value->memberPlace = 1;
                $cmptPlace==1;
                $value->status = 1;
                $value->clause = 1;
                $value = self::setOrderNewMember($value);
                 return $value->save(false);
            }
        }
        return null;
    }
    static function setMember($projet,$memberId, $role = self::STATUS_MEMBER,$parrentId = null) {
            if(Personne::findOne(['id'=>$memberId]) !=null){

                if(self::memberExist($memberId,$projet->id)){
                    $currentModel = self::getCurrentNewMemberAdd($projet,$memberId);
                     if($currentModel == null){
                        // tous les noms existants sont actifs, il faut en ajouter un nouveau
                        $model = new MemberProjet();
                        $model->memberId = $memberId ;
                        $model->projetId = $projet->id ;
                        $model->isParent = self::STATUS_PARRAIN == $role ;
                        $model->clause = 1 ;
                        $model->memberPlace =  self::getLastPlaceMember($model->projetId,$model->memberId) + 1; // prende le rnd du dernier nom du member et augmenter de 1
                        $model->save(false);
                     }
                    
                }else{
                    $model = new MemberProjet();
                    $model->memberId = $memberId ;
                    $model->isParent = self::STATUS_PARRAIN == $role ;
                    $model->projetId = $projet->id ;
                    $model->save(false);
                }
                if(self::STATUS_CHILD == $role){
                    $parrainage = new Parrainage();

                    $parrainage->memberParrainId = $parrentId; // ou une autre source
                    $parrainage->memberFiolId = $memberId; // par exemple
                    $parrainage->tontineId = $projet->id; // par exemple
                    $parrainage->status = 1; // si tu veux la date actuelle
                    $parrainage->save(false);
                }
            }
        return true ; 
    }
    static function getData($tontineId, $memberId,$memberPlace){
        return self::findOne(['memberId'=>$memberId,'projetId'=>$tontineId,'status'=>1,'memberPlace'=>$memberPlace]);
    }

    static function permutationMemberOrder($tontineId,$memberId1,$memberPlace1, $memberId2,$memberPlace2){
        
        $memberTontine1 = self::getData($tontineId,$memberId1,$memberPlace1);
        $memberTontine2 = self::getData($tontineId,$memberId2,$memberPlace2);
        $auxOrder = $memberTontine1->orderMember ;
        $memberTontine1->orderMember =  $memberTontine2->orderMember;
        $memberTontine2->orderMember =  $auxOrder;
        //save permutation order
        $memberTontine2->save(false);
        $memberTontine1->save(false);

        return true ;
    }
    static function getNextMemberCanReceive($tontineId,$amount,$idMember = NULL){
        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember ASC")->all();
        $modelActiveStep = StepTontine::getEndModel($tontineId);
        if($modelActiveStep != null){

            foreach($modelsMembers as $value){
                if($idMember == $value->memberId && PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id,$value->memberPlace) == null){
                    return [
                        'member'=>$value->member,
                        'order'=>$value->orderMember,
                        'memberPlace'=>$value->memberPlace,
                        'dataBank'=>DataBankOperator::getAllByMember($value->memberId,$amount),
                        'step'=>$modelActiveStep
                    ];
                }                
                if($idMember == NULL && PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id,$value->memberPlace) == null){
                    return [
                        'member'=>$value->member,
                        'order'=>$value->orderMember,
                        'memberPlace'=>$value->memberPlace,
                        'dataBank'=>DataBankOperator::getAllByMember($value->memberId,$amount),
                        'step'=>$modelActiveStep
                    ];
                }
            }
        }
        return null ;
        
    }
    static function getDataBankMemberCanReceive($memberId,$amount){
       return null;//  DataBankOperator::getAllByMember($memberId,$amount);
        
    }

    static function getNextManyMemberCanReceive($tontineId,$orderMember){

        $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId])->orderBy("orderMember ASC")->all();
        $modelActiveStep = StepTontine::getEndModel($tontineId);
        if($modelActiveStep != null){
            $datas = [];
            $cpt = 0 ;
            foreach($modelsMembers as $value){
                if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id,$value->memberPlace,$orderMember) == null){
                    $cpt ++ ;
                    $datas[] = [
                        'member'=>$value->member,
                        'order'=>$value->orderMember,
                        'memberPlace'=>$value->orderMember,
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
                if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id,$value->memberPlace) == null){
                    $cpt ++ ;
                    $datas[] = [
                        'member'=>$value->member->id,
                        'orderMember'=>$value->orderMember,
                        'memberPlace'=>$value->memberPlace,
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
                if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id,$value->memberPlace) == null){
                    
                    return $value->orderMember;
                }
            }
        
        }
        return null ;
        
    }


    /**
     * //get the last member receive tintine and close step after pay tontine
     */
    static function getLastMemberCanReceive($tontineId){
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
    static function getLastManyMemberCanReceive($tontineId,$orderMember,$count=true){
        //return self::find()->where(['status'=>1,'projetId'=>$tontineId,'memberPlace'=>$memberPlace,'orderMember'=>$orderMember])->orderBy("orderMember DESC")->count();
        
        if($count){  
            return self::find()->where(['status'=>1,'projetId'=>$tontineId,'orderMember'=>$orderMember])->orderBy("orderMember DESC")->count();

        }else{
            return self::find()->where(['status'=>1,'projetId'=>$tontineId,'orderMember'=>$orderMember])->orderBy("memberId DESC")->all();

        }
       /* $modelsMembers = self::find()->where(['status'=>1,'projetId'=>$tontineId,'memberPlace'=>$memberPlace,'orderMember'=>$orderMember])->orderBy("orderMember DESC")->all();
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
         */
        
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
            return $value;

            if(PayerReceiveTontine::ifReceivePayment($value->memberId,$modelActiveStep->id,$value->memberPlace) == null){
                return $value ;
            }
        }
        return null ;
        
    }
    public function setOrderIsNewMember(){
        $modelActiveStep = StepTontine::getEndModel($this->projetId);
        if($modelActiveStep && $modelActiveStep->numberByRound >1){
            // verify if current steptontine have many payment by round
            // if it is ok, set the group order members
            // get the last group member orders
            $orderCurrent =  self::getNextOrderMember($this->projetId);
            $lastCountMember = self::getLastManyMemberCanReceive($this->projetId,$this->orderMember);
           // $lastCountMember = self::getLastManyMemberCanReceive($this->projetId,$this->memberPlace,$this->orderMember);
            if($orderCurrent != null and $lastCountMember < $modelActiveStep->numberByRound){
                $this->orderMember = $orderCurrent ;
            }elseif($orderCurrent != null and $lastCountMember == $modelActiveStep->numberByRound){
                $this->orderMember = $orderCurrent + 1 ;
            }elseif($orderCurrent==null){
                $this->orderMember = 1;
            }
        }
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
            //self::setOrderNewMember($this);
            $this->setOrderIsNewMember();
            $this->createdAt = DateManager::dateNowDateTime();
            
        } elseif($this->status ==1) {
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }    
    
public function afterSave($insert, $changedAttributes)
{
    parent::afterSave($insert, $changedAttributes);
    Tontines::SetTontineCanStartStep($this->projetId);
    $modelActiveStep = StepTontine::getEndModel($this->projetId);
    $modelActiveStep->updateEndDate();
    $modelActiveStep->save(false);

    if ($this->isNewRecord) {

    }

    return true;
}

}
