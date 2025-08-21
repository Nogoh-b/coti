<?php

namespace app\modules\v2\modules\member\models;

use Yii;
use yii\db\ActiveRecord;
use app\modules\v2\modules\epargne\models\BankSystem;

/**
 * This is the model class for table "document_kyc".
 *
 * @property int    $personneId
 * @property int    $documentId
 * @property int    $bank_system_idbank_system
 * @property string $file
 * @property int    $file_size
 * @property string $document_type_name
 * @property int    $status
 * @property string $createdAt
 * @property string|null $updatedAt
 *
 * @property Personne   $personne
 * @property BankSystem $bankSystem
 */
class DocumentKyc extends ActiveRecord
{
    public static function tableName()
    {
        return 'document_kyc';
    }

    public function rules()
    {
        return [
            [['personneId','bank_system_idbank_system','file','file_size','document_type_name'], 'required'],
            [['personneId','documentId','bank_system_idbank_system','file_size'], 'integer'],
            [['status'], 'in', 'range' => [0,1,2]],
            [['document_type_name'], 'in', 'range' => ['back_cni','selfie','front_cni','pic']],
            [['createdAt','updatedAt'], 'safe'],
            [['file'], 'string', 'max' => 255],
            [['personneId'], 'exist', 'skipOnError' => true,
                'targetClass' => Personne::class,
                'targetAttribute' => ['personneId' => 'id']],
            [['bank_system_idbank_system'], 'exist', 'skipOnError' => true,
                'targetClass' => BankSystem::class,
                'targetAttribute' => ['bank_system_idbank_system' => 'idbank_system']],
        ];
    }

    public function attributeLabels()
    {
        return [
            'personneId'                => 'Personne ID',
            'documentId'                => 'Document ID',
            'bank_system_idbank_system' => 'Bank System ID',
            'file'                      => 'File Path',
            'file_size'                 => 'File Size',
            'document_type_name'        => 'Document Type',
            'status'                    => 'Status',
            'createdAt'                 => 'Created At',
            'updatedAt'                 => 'Updated At',
        ];
    }

    public function fields() {

        $fields=parent::fields();

        return $fields +[
        
            'member'=>function ($model) {
                return $model->personne ;
            },
        ];
    }

    public function getPersonne()
    {
        return $this->hasOne(Personne::class, ['id' => 'personneId']);
    }

    public static function getPersonneDocsValidate(int $personneId): array
    {
        return self::find()
            ->where([
                'personneId' => $personneId,
                'status'     => 1,          // uniquement validés
            ])
        ->orderBy(['createdAt' => SORT_ASC])
        ->all();
    }


    public function getBankSystem()
    {
        return $this->hasOne(BankSystem::class, ['idbank_system' => 'bank_system_idbank_system']);
    }
}
