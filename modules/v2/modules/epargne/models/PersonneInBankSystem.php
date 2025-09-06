<?php

namespace app\modules\v2\modules\epargne\models;
use app\modules\v2\modules\member\models\Personne;
use app\modules\v2\modules\account\models\User;


use yii\db\Expression;
use app\modules\v2\modules\member\models\DocumentKyc;
use Yii;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "personne_in_bank_system".
 *
 * @property int $personne_id
 * @property int $bank_system_idbank_system
 * @property string $code_customer
 * @property string $actor
 * @property string $status
 * @property string $number_saving_account
 * @property string $date
 *
 * @property User $personne
 * @property BankSystem $bankSystem
 */
class PersonneInBankSystem extends ActiveRecord
{


    const ACTOR_PERSONNE = 'PERSONNE';
    const ACTOR_ASSOCIATION = 'ASSOCIATION';
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'personne_in_bank_system';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['personne_id', 'bank_system_idbank_system', 'code_customer'], 'required'],
            [['personne_id', 'bank_system_idbank_system'], 'integer'],
            [['date'], 'safe'],
            [['code_customer','actor'], 'string', 'max' => 45],
            [['personne_id'], 'exist', 'skipOnError' => true,
                'targetClass' => User::class,
                'targetAttribute' => ['personne_id' => 'id']],
            [['bank_system_idbank_system'], 'exist', 'skipOnError' => true,
                'targetClass' => BankSystem::class,
                'targetAttribute' => ['bank_system_idbank_system' => 'idbank_system']],
            [['status'], 'integer'],
            [['number_saving_account'], 'string', 'max' => 45],
            ['status', 'default', 'value' => 1],
            [['actor'], 'in', 'range' => [self::ACTOR_PERSONNE,self::ACTOR_ASSOCIATION]],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'personne_id'             => 'Personne ID',
            'bank_system_idbank_system' => 'Bank System ID',
            'code_customer'           => 'Code Customer',
            'date'                    => 'Linked At',
        ];
    }

    /**
     * Gets query for [[Personne]].
     *
     * @return \yii\db\ActiveQuery
     */
    /*public function getPersonne()
    {
        return $this->hasOne(Personne::class, ['id' => 'personne_id']);
    }*/
    public function getPersonne()
    {
        // Adaptez ceci selon votre schéma de base de données
        return $this->hasOne(User::className(), ['id' => 'personne_id']);
    }
    /**
     * Gets query for [[BankSystem]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBankSystem()
    {
        return $this->hasOne(BankSystem::class,
            ['idbank_system' => 'bank_system_idbank_system']);
    }

    // ...

    /**
     * Renvoie les code_customer où le compte épargne est renseigné
     * et où la personne n'a AUCUN document KYC validé parmi front_cni/back_cni/selfie
     * pour le même bank system.
     *
     * @param string[] $types
     * @return string[]  Liste de code_customer
     */
    // use yii\db\Expression;

    public static function findCodesWithoutValidatedKyc(array $types = ['front_cni','back_cni','selfie']): array
    {
        $q = self::find()
            ->alias('pibs')
            ->select([
                'code_customer' => 'pibs.code_customer',
                'personne_id'   => 'pibs.personne_id',
            ])
            // number_saving_account non NULL (et non vide)
            ->where(['not', ['pibs.number_saving_account' => null]])
            ->andWhere(['<>', 'pibs.number_saving_account', '']);

        // Sous-requête corrélée: existe un DocumentKyc validé de l'un des types
        $sub = \app\modules\v2\modules\member\models\DocumentKyc::find()
            ->alias('dk')
            ->select(new Expression('1'))
            ->where('dk.personneId = pibs.personne_id')
            ->andWhere('dk.bank_system_idbank_system = pibs.bank_system_idbank_system')
            ->andWhere(['dk.status' => 1])
            ->andWhere(['in', 'dk.document_type_name', $types]);

        // Garder ceux pour lesquels la sous-requête n'existe PAS
        $q->andWhere(['not exists', $sub])
        ->distinct(true)
        ->asArray();              // ⟵ pour obtenir un tableau associatif

        return $q->all();           // ex: [ ['code_customer'=>'8916906','personne_id'=>97], ... ]
    }


    public static function findCodesWithIncompleteValidatedKyc(array $types = ['front_cni','back_cni','selfie']): array
    {
        // Sous-requête: compte des documents KYC validés par (personneId, bank_system)
        $sub = \app\modules\v2\modules\member\models\DocumentKyc::find()
            ->alias('dk')
            ->select([
                'personneId' => 'dk.personneId',
                'bank_system_idbank_system' => 'dk.bank_system_idbank_system',
                'nb' => new \yii\db\Expression('COUNT(DISTINCT dk.document_type_name)')
            ])
            ->where(['dk.status' => 1])
            ->andWhere(['in', 'dk.document_type_name', $types])
            ->groupBy(['dk.personneId', 'dk.bank_system_idbank_system']);

        // Requête principale
        $q = self::find()
            ->alias('pibs')
            ->select([
                'code_customer' => 'pibs.code_customer',
                'personne_id'   => 'pibs.personne_id',
            ])
            // number_saving_account non NULL et non vide
            ->where(['not', ['pibs.number_saving_account' => null]])
            ->andWhere(['<>', 'pibs.number_saving_account', ''])
            // join sur le comptage des KYC validés
            ->leftJoin(['kvc' => $sub], 'kvc.personneId = pibs.personne_id AND kvc.bank_system_idbank_system = pibs.bank_system_idbank_system')
            // garder ceux dont nb < total requis (ou aucun doc => nb IS NULL)
            ->andWhere([
                'or',
                ['kvc.nb' => null],
                ['<', 'kvc.nb', count($types)],
            ])
            ->distinct(true)
            ->asArray();

        return $q->all();
    }


    /**
     * Variante filtrée par un bank system précis.
     */
    public static function findCodesWithoutValidatedKycByBankSystem(
        int $bankSystemId,
        array $types = ['front_cni','back_cni','selfie']
    ): array {
        $q = self::find()
            ->alias('pibs')
            ->select('pibs.code_customer')
            ->where(['pibs.bank_system_idbank_system' => $bankSystemId])
            ->andWhere(['not', ['pibs.number_saving_account' => null]])
            ->andWhere(['<>', 'pibs.number_saving_account', '']);

        $sub = DocumentKyc::find()
            ->alias('dk')
            ->select(new Expression('1'))
            ->where('dk.personneId = pibs.personne_id')
            ->andWhere('dk.bank_system_idbank_system = pibs.bank_system_idbank_system')
            ->andWhere(['dk.status' => 1])
            ->andWhere(['in', 'dk.document_type_name', $types]);

        $q->andWhere(['not exists', $sub])->distinct();

        return $q->column();
    }


}
