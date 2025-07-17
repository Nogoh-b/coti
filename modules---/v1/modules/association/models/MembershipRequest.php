<?php

namespace app\modules\v1\modules\association\models;

use app\modules\v1\modules\member\models\Personne;
use app\modules\v1\base\ActiveRecord;
use app\modules\v1\modules\association\models\Tontines;
use app\modules\v1\modules\association\models\MembershipReasons;
use Yii;


/**
 * This is the model class for table "membership_request".
 *
 * @property int $id
 * @property int $tontine_id
 * @property int $sender_id
 * @property int|null $target_id
 * @property string $role
 * @property string $action
 * @property string $origin
 * @property string $status
 * @property string|null $reason
 * @property int|null $reason_id
 * @property int|null $processed_by
 * @property string|null $processed_at
 * @property string $created_at
 * @property string $updated_at
  * @property Personne $sender
  * @property Personne $target
 * @property Tontines $tontine 
 * @property Tontines $reasonDefault 
 */
class MembershipRequest extends ActiveRecord
{

    /**
     * ENUM field values
     */
    const ROLE_PARENT = 'parent';
    const ROLE_CHILD = 'child';
    const ROLE_MEMBER = 'member';
    const ACTION_JOIN = 'join';
    const ACTION_EXIT = 'exit';
    const ORIGIN_ADMIN = 'admin';
    const ORIGIN_PARENT = 'parent';
    const ORIGIN_MEMBER = 'member';
    const ORIGIN_CHILD = 'child';
    const STATUS_PENDING = 'pending';
    const STATUS_ACCEPTED = 'accepted';
    const STATUS_REFUSED = 'refused';
    const STATUS_EXPIRED = 'expired';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'membership_request';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['target_id', 'reason', 'reason_id', 'processed_by', 'processed_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => 'pending'],
            [['tontine_id', 'sender_id', 'target_id' , 'role', 'action', 'origin'], 'required'],
            [['tontine_id', 'sender_id', 'target_id', 'reason_id', 'processed_by'], 'integer'],
            [['role', 'action', 'origin', 'status', 'reason'], 'string'],
            [['processed_at', 'created_at', 'updated_at'], 'safe'],
            ['role', 'in', 'range' => array_keys(self::optsRole())],
            ['action', 'in', 'range' => array_keys(self::optsAction())],
            ['origin', 'in', 'range' => array_keys(self::optsOrigin())],
            ['status', 'in', 'range' => array_keys(self::optsStatus())],
        ];
    }
    public function fields() {

        $fields = [
            'id',
            'target_id',
            'sender_id',
            'role',
            'action',
            'origin',
            'status',
            'processed_by',
            'processed_at',
            'createdAt',
            'updatedAt',

            // Champs personnalisés
            'reason' => function ($model) {
                return $model->reason0 ? $model->reason0->reason : $model->reason;
            },
            'sender' => function ($model) {
                return $model->sender;
            },
            'target' => function ($model) {
                return $model->target;
            },
            'tontine' => function ($model) {
                return $model->tontine;
            },
        ];

        return $fields;
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'tontine_id' => 'Tontine ID',
            'sender_id' => 'Sender ID',
            'target_id' => 'Target ID',
            'role' => 'Role',
            'action' => 'Action',
            'origin' => 'Origin',
            'status' => 'Status',
            'reason' => 'Reason',
            'reason_id' => 'Reason ID',
            'processed_by' => 'Processed By',
            'processed_at' => 'Processed At',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }



    public function getSender()
    {
        return $this->hasOne(Personne::class, ['id' => 'sender_id']);
    }

    public function getTarget()
    {
        return $this->hasOne(Personne::class, ['id' => 'target_id']);
    }

    public function getTontine()
    {
        return $this->hasOne(Tontines::class, ['id' => 'tontine_id']);
    }
    public function getReasonDefault()
    {
        return $this->hasOne(MembershipReasons::class, ['id' => 'reason_id']);
    }
    public function getReason0()
    {
        return $this->hasOne(MembershipReasons::class, ['id' => 'reason_id']);
    }
    /**
     * column role ENUM value labels
     * @return string[]
     */
    public static function optsRole()
    {
        return [
            self::ROLE_PARENT => 'parent',
            self::ROLE_CHILD => 'child',
            self::ROLE_MEMBER => 'member',
        ];
    }

    /**
     * column action ENUM value labels
     * @return string[]
     */
    public static function optsAction()
    {
        return [
            self::ACTION_JOIN => 'join',
            self::ACTION_EXIT => 'exit',
        ];
    }

    /**
     * column origin ENUM value labels
     * @return string[]
     */
    public static function optsOrigin()
    {
        return [
            self::ORIGIN_ADMIN => 'admin',
            self::ORIGIN_PARENT => 'parent',
            self::ORIGIN_MEMBER => 'member',
        ];
    }

    /**
     * column status ENUM value labels
     * @return string[]
     */
    public static function optsStatus()
    {
        return [
            self::STATUS_PENDING => 'pending',
            self::STATUS_ACCEPTED => 'accepted',
            self::STATUS_REFUSED => 'refused',
            self::STATUS_EXPIRED => 'expired',
        ];
    }

    /**
     * @return string
     */
    public function displayRole()
    {
        return self::optsRole()[$this->role];
    }

    /**
     * @return bool
     */
    public function isRoleParent()
    {
        return $this->role === self::ROLE_PARENT;
    }

    public function setRoleToParent()
    {
        $this->role = self::ROLE_PARENT;
    }

    /**
     * @return bool
     */
    public function isRoleChild()
    {
        return $this->role === self::ROLE_CHILD;
    }

    public function setRoleToChild()
    {
        $this->role = self::ROLE_CHILD;
    }

    /**
     * @return bool
     */
    public function isRoleMember()
    {
        return $this->role === self::ROLE_MEMBER;
    }

    public function setRoleToMember()
    {
        $this->role = self::ROLE_MEMBER;
    }

    /**
     * @return string
     */
    public function displayAction()
    {
        return self::optsAction()[$this->action];
    }

    /**
     * @return bool
     */
    public function isActionJoin()
    {
        return $this->action === self::ACTION_JOIN;
    }

    public function setActionToJoin()
    {
        $this->action = self::ACTION_JOIN;
    }

    /**
     * @return bool
     */
    public function isActionExit()
    {
        return $this->action === self::ACTION_EXIT;
    }

    public function setActionToExit()
    {
        $this->action = self::ACTION_EXIT;
    }

    /**
     * @return string
     */
    public function displayOrigin()
    {
        return self::optsOrigin()[$this->origin];
    }

    /**
     * @return bool
     */
    public function isOriginAdmin()
    {
        return $this->origin === self::ORIGIN_ADMIN;
    }

    public function setOriginToAdmin()
    {
        $this->origin = self::ORIGIN_ADMIN;
    }

    /**
     * @return bool
     */
    public function isOriginParent()
    {
        return $this->origin === self::ORIGIN_PARENT;
    }

    public function setOriginToParent()
    {
        $this->origin = self::ORIGIN_PARENT;
    }

    /**
     * @return bool
     */
    public function isOriginMember()
    {
        return $this->origin === self::ORIGIN_MEMBER;
    }

    public function setOriginToMember()
    {
        $this->origin = self::ORIGIN_MEMBER;
    }

    /**
     * @return string
     */
    public function displayStatus()
    {
        return self::optsStatus()[$this->status];
    }

    /**
     * @return bool
     */
    public function isStatusPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function setStatusToPending()
    {
        $this->status = self::STATUS_PENDING;
    }

    /**
     * @return bool
     */
    public function isStatusAccepted()
    {
        return $this->status === self::STATUS_ACCEPTED;
    }

    public function setStatusToAccepted()
    {
        $this->status = self::STATUS_ACCEPTED;
    }

    /**
     * @return bool
     */
    public function isStatusRefused()
    {
        return $this->status === self::STATUS_REFUSED;
    }

    public function setStatusToRefused()
    {
        $this->status = self::STATUS_REFUSED;
    }

    /**
     * @return bool
     */
    public function isStatusExpired()
    {
        return $this->status === self::STATUS_EXPIRED;
    }

    public function setStatusToExpired()
    {
        $this->status = self::STATUS_EXPIRED;
    }

    public function beforeSave($insert) {
        parent::beforeSave($insert);
        return true;
    }

}
