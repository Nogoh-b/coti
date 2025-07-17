<?php

namespace app\modules\v2\modules\epargne\controllers\actions\kyc_saving_account;


use app\modules\v2\base\BaseAction;
use app\modules\v2\base\CoreApiHelper;
use Yii;
use yii\web\UploadedFile;
use yii\httpclient\Client;
use yii\web\BadRequestHttpException;

class CreateAction extends BaseAction
{
    use CoreApiHelper;
    public $modelClass = Country::class;

    public function run()
    {

        $dto = Yii::$app->request->getBodyParams();  
            // par ex. ['accountId'=>123, 'type'=>'ID_CARD', …]

            // 2) Récupérer le fichier uploadé (name="file")
            /** @var UploadedFile $file */
            $file = UploadedFile::getInstanceByName('file');
            if (!$file) {
                throw new BadRequestHttpException('Aucun fichier uploadé.');
            }

            $params = array_merge($dto, [
                'file' => $file,
            ]);

            // On envoie en multipart/form-data
            $coreResponse = $this->callCoreMultipartCurl(
            'POST',
            'documents/savings-accounts',
            $params,
            'file'
            );

            // Renvoi au client : au minimum le fileName
            return [
                'fileName'     => $file->name,
                'coreResponse' => $coreResponse,
            ];
            // return $data;
        }
    }

