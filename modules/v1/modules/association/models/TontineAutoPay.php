<?php

namespace app\modules\v1\modules\association\models;
use app\modules\v2\modules\member\models\Personne;
use Yii;

/**
 * This is the model class for table "{{%tontine_autopay}}".
 *
 * @property int $id
 * @property int $tontine_id
 * @property int $member_id
 * @property int $status
 * @property string|null $next_run_at
 * @property string $created_at
 * @property string $updated_at
 * @property string $operation
 *
 * @property Personne $member
 * @property Tontines $tontine
 */
class TontineAutoPay extends \yii\db\ActiveRecord
{

    const OP_PAY     = 'PAY';
    const OP_RECEIVE = 'RECEIVE';

    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE   = 1;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%tontine_autopay}}';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['next_run_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 1],
            [['operation'], 'default', 'value' => 'PAY'],
            [['tontine_id', 'member_id'], 'required'],
            [['tontine_id', 'member_id', 'status'], 'integer'],
            [['next_run_at', 'created_at', 'updated_at'], 'safe'],
            [['operation'], 'string', 'max' => 10],
            [['tontine_id', 'member_id', 'operation'], 'unique', 'targetAttribute' => ['tontine_id', 'member_id', 'operation']],
            [['member_id'], 'exist', 'skipOnError' => true, 'targetClass' => Personne::class, 'targetAttribute' => ['member_id' => 'id']],
            [['tontine_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tontines::class, 'targetAttribute' => ['tontine_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tontine_id' => 'Tontine ID',
            'member_id' => 'Member ID',
            'status' => 'Status',
            'next_run_at' => 'Next Run At',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'operation' => 'Operation',
        ];
    }

    /**
     * Gets query for [[Member]].
     *
     * @return \yii\db\ActiveQuery|\app\models\PersonneQuery
     */
    public function getMember()
    {
        return $this->hasOne(Personne::class, ['id' => 'member_id']);
    }

    /**
     * Gets query for [[Tontine]].
     *
     * @return \yii\db\ActiveQuery|\app\models\TontinesQuery
     */
    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontine_id']);
    }

    /**
     * {@inheritdoc}
     * @return \app\models\TontineAutoPayQuery the active query used by this AR class.
     */
    public static function find()
    {
        return new \app\models\TontineAutoPayQuery(get_called_class());
    }


    /**
    * Retourne les membres (Personne) d'une tontine avec statut actif (status=1).
    * Optionnel: filtrer par operation ('PAY'|'RECEIVE').
    *
    * @param int $tontineId
    * @param string|null $operation
    * @param bool $asArray  true => tableaux associatifs, false => objets Personne
    * @return array|\app\modules\v2\modules\member\models\Personne[]
    */
    public static function findActiveMembersByTontineWith(
        int $tontineId,
        ?string $operation = null,
        array $with = [],
        bool $asArray = false
    ) {
        $q = Personne::find()
            ->alias('p')
            ->select(['p.*'])
            ->innerJoin('{{%tontine_autopay}} ap', 'ap.member_id = p.id')
            ->andWhere([
                'ap.tontine_id' => $tontineId,
                'ap.status'     => TontineAutoPay::STATUS_ACTIVE,
            ]);

        if ($operation !== null) {
            $q->andWhere(['ap.operation' => $operation]); // 'PAY' | 'RECEIVE'
        }

        if (!empty($with)) {
            $q->with($with); // relations de Personne: ['country','documentsKyc', ...]
        }

        $q->groupBy('p.id')->orderBy(['p.id' => SORT_ASC]);

        return $asArray ? $q->asArray()->all() : $q->all();
    }


     /**
     * Retourne l'enregistrement de retrait (RECEIVE) pour un utilisateur dans une tontine spécifique
     *
     * @param int $tontineId
     * @param int $memberId
     * @param bool $activeOnly true pour seulement les enregistrements actifs
     * @return TontineAutoPay|null
     */
    public static function findReceiveByTontineAndMember(int $tontineId, int $memberId, bool $activeOnly = true)
    {
        $query = self::find()
            ->where([
                'tontine_id' => $tontineId,
                'member_id' => $memberId,
                'operation' => self::OP_RECEIVE
            ]);

        if ($activeOnly) {
            $query->andWhere(['status' => self::STATUS_ACTIVE]);
        }

        return $query->one();
    }

    /**
     * Retourne l'enregistrement de paiement (PAY) pour un utilisateur dans une tontine spécifique
     *
     * @param int $tontineId
     * @param int $memberId
     * @param bool $activeOnly true pour seulement les enregistrements actifs
     * @return TontineAutoPay|null
     */
    public static function findPayByTontineAndMember(int $tontineId, int $memberId, bool $activeOnly = true)
    {
        $query = self::find()
            ->where([
                'tontine_id' => $tontineId,
                'member_id' => $memberId,
                'operation' => self::OP_PAY
            ]);

        if ($activeOnly) {
            $query->andWhere(['status' => self::STATUS_ACTIVE]);
        }

        return $query->one();
    }

    /**
     * Retourne les deux enregistrements (PAY et RECEIVE) pour un utilisateur dans une tontine spécifique
     *
     * @param int $tontineId
     * @param int $memberId
     * @param bool $activeOnly true pour seulement les enregistrements actifs
     * @return TontineAutoPay[]
     */
    public static function findBothByTontineAndMember(int $tontineId, int $memberId, bool $activeOnly = true)
    {
        $query = self::find()
            ->where([
                'tontine_id' => $tontineId,
                'member_id' => $memberId
            ])
            ->andWhere(['IN', 'operation', [self::OP_PAY, self::OP_RECEIVE]]);

        if ($activeOnly) {
            $query->andWhere(['status' => self::STATUS_ACTIVE]);
        }

        return $query->all();
    }

    /**
     * Retourne tous les enregistrements de retrait (RECEIVE) pour une tontine spécifique
     *
     * @param int $tontineId
     * @param bool $activeOnly true pour seulement les enregistrements actifs
     * @return TontineAutoPay[]
     */
    public static function findAllReceiveByTontine(int $tontineId, bool $activeOnly = true)
    {
        $query = self::find()
            ->where([
                'tontine_id' => $tontineId,
                'operation' => self::OP_RECEIVE
            ]);

        if ($activeOnly) {
            $query->andWhere(['status' => self::STATUS_ACTIVE]);
        }

        return $query->all();
    }

    /**
     * Retourne tous les enregistrements de paiement (PAY) pour une tontine spécifique
     *
     * @param int $tontineId
     * @param bool $activeOnly true pour seulement les enregistrements actifs
     * @return TontineAutoPay[]
     */
    public static function findAllPayByTontine(int $tontineId, bool $activeOnly = true)
    {
        $query = self::find()
            ->where([
                'tontine_id' => $tontineId,
                'operation' => self::OP_PAY
            ]);

        if ($activeOnly) {
            $query->andWhere(['status' => self::STATUS_ACTIVE]);
        }

        return $query->all();
    }

    /**
     * Vérifie si un utilisateur a un retrait actif dans une tontine
     *
     * @param int $tontineId
     * @param int $memberId
     * @return bool
     */
    public static function hasActiveReceive(int $tontineId, int $memberId): bool
    {
        return self::find()
            ->where([
                'tontine_id' => $tontineId,
                'member_id' => $memberId,
                'operation' => self::OP_RECEIVE,
                'status' => self::STATUS_ACTIVE
            ])
            ->exists();
    }

    /**
     * Vérifie si un utilisateur a un paiement actif dans une tontine
     *
     * @param int $tontineId
     * @param int $memberId
     * @return bool
     */
    public static function hasActivePay(int $tontineId, int $memberId): bool
    {
        return self::find()
            ->where([
                'tontine_id' => $tontineId,
                'member_id' => $memberId,
                'operation' => self::OP_PAY,
                'status' => self::STATUS_ACTIVE
            ])
            ->exists();
    }

    /**
     * Vérifie si un utilisateur a les deux opérations actives dans une tontine
     *
     * @param int $tontineId
     * @param int $memberId
     * @return bool
     */
    public static function hasBothActive(int $tontineId, int $memberId): bool
    {
        $count = self::find()
            ->where([
                'tontine_id' => $tontineId,
                'member_id' => $memberId,
                'status' => self::STATUS_ACTIVE
            ])
            ->andWhere(['IN', 'operation', [self::OP_PAY, self::OP_RECEIVE]])
            ->count();

        return $count === 2;
    }

    /**
     * Retourne les enregistrements avec les relations chargées
     *
     * @param int $tontineId
     * @param int $memberId
     * @param array $with relations à charger (ex: ['member', 'tontine'])
     * @param bool $activeOnly
     * @return TontineAutoPay[]
     */
    public static function findByTontineAndMemberWithRelations(int $tontineId, int $memberId, array $with = [], bool $activeOnly = true)
    {
        $query = self::find()
            ->where([
                'tontine_id' => $tontineId,
                'member_id' => $memberId
            ]);

        if ($activeOnly) {
            $query->andWhere(['status' => self::STATUS_ACTIVE]);
        }

        if (!empty($with)) {
            $query->with($with);
        }

        return $query->all();
    }


}
