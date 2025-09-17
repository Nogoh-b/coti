<?php
namespace app\modules\v2\modules\epargne\controllers\actions\banks;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\PersonneInBankSystem;
use app\modules\v2\base\CoreApiHelper;
use app\modules\v2\modules\epargne\services\CompteEpargneService;
use yii\web\ServerErrorHttpException;
use app\modules\v2\components\CodeCash;

class ValidateLinkedAccountAction extends BaseAction
{
    use CoreApiHelper;
    public function run($personneId)
    {
        $request = Yii::$app->request->post();
        //$personneId = $request['personne_id'] ?? null;
        $bankSystemId = $request['bank_system_id'] ?? null;
        $numberSavingAccount = $request['number_saving_account'] ?? null;
        $actor = $request['actor'] ?? null;
        $model = PersonneInBankSystem::findOne([
            'personne_id' => $personneId,
            // 'bank_system_idbank_system' => $bankSystemId
            'status' => 1
        ]);
        if ($model) {
            throw new ServerErrorHttpException('Vous avez deja un compte lié.');
        }
        $resp = $this->callCore('POST', 'savings-accounts/validate-link-account', $request, $request);
        if(isset($resp['data']) && isset($resp['data']['number_saving_account'])){

            $cEservice = new CompteEpargneService();
            $coreData =  $cEservice->getAccount($resp['data']['number_saving_account']);
            $sa = $coreData;
            $mapping = new PersonneInBankSystem();
            $mapping->personne_id               = $personneId;
            $mapping->bank_system_idbank_system = $bankSystemId;
            $mapping->actor = $actor ?? "PERSONNE";
            $mapping->status = 1;
            // Suppose que l'API renvoie "customer_code"
            $mapping->code_customer             = $sa['customer']['customer_code'] ?? NULL;
            $mapping->number_saving_account     = $sa['number_savings_account'] ?? NULL;
            $mapping->date                      = date('Y-m-d H:i:s');
            if (!$mapping->save()) {
                // Si la sauvegarde échoue, on retourne une 500 avec les erreurs
                throw new ServerErrorHttpException('Impossible d’enregistrer le lien Personne↔BankSystem : '
                    . json_encode($mapping->getFirstErrors()));
            }
            $description = $sa['customer']['first_name'] . ' '.$sa['customer']['last_name'];
            $code_cash = CodeCash::getCodeCash($sa['number_savings_account'] , $description,'10000000',Yii::getAlias('@categoryEpargneMfinances'));
            if($code_cash)
                $responseSA = $this->callCore('GET', 'savings-accounts/'. $sa['id'] .'/upadate-code-cash/'. $code_cash, [], []);
            Yii::$app->response->setStatusCode(201);
            return $coreData;
        }

        return $resp;

        if (!$model) {
            throw new NotFoundHttpException("Aucune liaison trouvée ou accpter pour cette personne et banque.");
        }

        $model->status = 1;
        if (!$model->save()) {
            return ['success' => false, 'errors' => $model->errors];
        }

        return ['success' => true, 'message' => 'Liaison validée avec succès.'];
    }
}
