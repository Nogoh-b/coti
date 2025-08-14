<?php

namespace app\modules\v2\modules\epargne\controllers\actions\bank;

use app\modules\v2\modules\epargne\models\BankOperator;
use Yii;
use yii\web\BadRequestHttpException;

class UpdateSoldAction extends \app\modules\v2\base\BaseAction
{
    public function run()
    {
        try {
            $json = Yii::$app->request->getRawBody();
            
            // Check if request body is empty
            if (empty($json)) {
                throw new BadRequestHttpException('Request body cannot be empty');
            }
            
            $dto = json_decode($json);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new BadRequestHttpException('Invalid JSON data: ' . json_last_error_msg());
            }
            
            // Validate required fields
            if (!isset($dto->provider)) {
                throw new BadRequestHttpException('Missing required field: provider');
            }
            
            if (!isset($dto->isCredit)) {
                throw new BadRequestHttpException('Missing required field: isCredit');
            }
            
            if (!isset($dto->amount)) {
                throw new BadRequestHttpException('Missing required field: amount');
            }
            
            $operationType = $dto->isCredit == 1 ? 
                BankOperator::CREDIT_OPERATION : 
                BankOperator::DEBIT_OPERATION;
            
            if (BankOperator::updateSoldeDataBankOperators(
                $dto->provider,
                $operationType,
                $dto->amount
            )) {
                return ['success' => true];
            }
            
            return ['success' => false, 'message' => 'Failed to update balance'];
            
        } catch (\Exception $e) {
            Yii::error($e->getMessage(), 'bank');
            throw new BadRequestHttpException($e->getMessage());
        }
    }
}