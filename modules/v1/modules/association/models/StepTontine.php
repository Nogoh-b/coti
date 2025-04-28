<?php

namespace app\modules\v1\modules\association\models;

use app\components\DateManager;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\association\models\Tontines;
use app\modules\v1\modules\association\models\MemberProjet;
use Yii;

/**
 * This is the model class for table "step_tontine".
 *
 * @property int $id
 * @property int $tontineId
 * @property string $start_at
 * @property string $name
 * @property string $end_at
 * @property int $status 
 * @property int $numberByRound
 * @property int $periodicity
 * @property string $createdAt
 * @property string $updatedAt
 * @property string $parentsNumber
 * @property string $fiolsNumber
 * @property string $min_saving_percent
 * @property string $reserve_deduction
 * @property string $delay_before_cover
 * @property string $allow_auto_cover
 *
 * @property PayerReceiveTontine[] $payerReceiveTontines
 * @property Tontines $tontine
 * @property WantToPayReceiveTontine[] $wantToPayReceiveTontines
 */
class StepTontine extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'step_tontine';
    }
    public function fields()
    {
        $fields = parent::fields();

        // Ajouter explicitement les champs si non présents
        $fields[] = 'parentsNumber';
        $fields[] = 'fiolsNumber';
        $fields[] = 'min_saving_percent';
        $fields[] = 'reserve_deduction';
        $fields[] = 'delay_before_cover';
        $fields[] = 'allow_auto_cover';

        return $fields;
    }
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['tontineId','name' ,'start_at','periodicity'], 'required'],
            [['tontineId', 'status','numberByRound','parentsNumber','fiolsNumber','delay_before_cover'], 'integer'],
            [['min_saving_percent', 'reserve_deduction','periodicity'], 'number'],
            [['delay_before_cover'], 'boolean'],
            [['start_at', 'end_at', 'createdAt', 'updatedAt'], 'safe'],
            [['tontineId'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontineId' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tontineId' => 'Tontine ID',
            'start_at' => 'Start At',
            'end_at' => 'End At',
            'status' => 'Status',
            'createdAt' => 'Created At',
            'updatedAt' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[PayerReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerReceiveTontines()
    {
        return $this->hasMany(PayerReceiveTontine::class, ['stepTontineId' => 'id'])->where(
                                                                                            [
                                                                                                'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                            ])->orderBy("createdAt DESC");
    }

    /**
     * Gets query for [[Tontine]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontineId']);
    }

    static function canStartStepPrivateTontine($tontineId){
        $modelTontine = Tontines::findOne($tontineId);
        $modelActiveStep = self::getEndModel($tontineId);
        if(!$modelActiveStep){
            return false;
        }
        $membersCount = MemberProjet::find()->where(['status' => 1, 'projetId' => $tontineId])->count();
        $hasNoParent = $modelActiveStep->parentsNumber && $modelActiveStep->fiolsNumber;
        return  !$hasNoParent ? $membersCount > 1 : $modelActiveStep->parentsNumber * $modelActiveStep->fiolsNumber == $membersCount  ;
    }
    
    /**
     * Gets query for [[PayerTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPayerTontines()
    {
        if(isset($_GET['memberId'])){
            return $this->hasMany(PayerTontine::class, ['stepTontineId' => 'id'])->where(
                [
                    'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                    'memberReceiveTontineId'=>$_GET['memberId'],
                    'fromTontine'=>1
                ])->orderBy("createdAt DESC");
        }
        return $this->hasMany(PayerTontine::class, ['stepTontineId' => 'id'])->where(
                                                                                    [
                                                                                        'status'=>PayerTontine::PAYMENT_STATUS_SUCCESS,
                                                                                        'fromTontine'=>1
                                                                                    ])->orderBy("createdAt DESC");
    }
    /**
     * Gets query for [[WantToPayReceiveTontines]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getWantToPayReceiveTontines()
    {
        return $this->hasMany(WantToPayReceiveTontine::class, ['stepTontineId' => 'id']);
    }
    static function getEndModel($tontineId){
        return self::findOne(['status'=>1,'tontineId'=>$tontineId]);
    }
    
    public function beforeValidate()
    {
        $tontine = Tontines::find(['id' => $this->tontineId])->one();
        if ($this->isNewRecord && !$tontine->is_premium) {
            $this->numberByRound = 1;
        } 
        return true ;
    }

    
    public function updateEndDate(){
        // Périodes en jours
        $daysByPeriodicity = [
            0 => 1,    // Journalier
            1 => 7,    // Hebdomadaire
            2 => 30    // Mensuel (option : utiliser DateInterval)
        ];

        // Sécurité : si périodicité non définie, mettre à journalier
        $periodicity = isset($this->periodicity) ? $this->periodicity : 0;
        $days = $daysByPeriodicity[$periodicity] ?? 1;

        // Nombre total de membres de la tontine
        $totalMembers = MemberProjet::find()->where(['projetId' => $this->tontineId, 'status' => 1])->count();
        // Nombre de personnes qui reçoivent à chaque tour
        $perRound = $this->numberByRound;

        // Calcul du nombre de tours
        $rounds = ceil($totalMembers / $perRound);

        // Calcul de la date de fin
        $start = new \DateTime($this->start_at);
        $interval = new \DateInterval("P" . ($rounds * $days) . "D");
        $end = clone $start;
        $end->add($interval);

        // Affectation de end_at
        $this->end_at = $end->format('Y-m-d H:i:s');
    }



    /// ajouter le declencheur afterSave pour mettre l'ancienne phase a status=0
    public function beforeSave($insert)
    {
        if ($this->isNewRecord) {
            // id step exist for current tontine, close it before create the new 
            $modelExist = self::getEndModel($this->tontine->id);  
            if($modelExist!=null){
                $modelExist->status = 0;
                $modelExist->save(false);
            }
            $this->createdAt = DateManager::dateNowDateTime();
            $this->tontine->is_open = 1 ;
            $this->tontine->save(false);
            $this->updateEndDate();
       
            
        } else {
            $this->updatedAt = DateManager::dateNowDateTime();
        }

        return true;
    }
    
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);

        if ($this->isNewRecord) {
            $this->parentsNumber = null;
            $this->fiolsNumber = null;
            $this->save(false);
            Tontines::SetTontineCanStartStep($this->tontineId);
        }

        return true;
    }
}
