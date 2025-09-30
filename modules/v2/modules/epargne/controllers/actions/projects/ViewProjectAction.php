<?php

namespace app\modules\v2\modules\epargne\controllers\actions\projects;

use Yii;
use yii\web\NotFoundHttpException;
use yii\web\ServerErrorHttpException;
use app\modules\v2\base\BaseAction;
use app\modules\v2\modules\epargne\models\ProjetEpargne;
use app\modules\v2\modules\epargne\services\EpargneTransactionService;
use app\modules\v2\modules\epargne\models\StepSavingProject;

/**
 * ViewProjectAction returns details of a single project.
 */
class ViewProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = ProjetEpargne::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Project not found: $id");
        }

       try {
            if(ProjetEpargne::STATUS_INIT === $model->status && !empty($model->member->personneInBankSystems)){
                $code =  $model->member->personneInBankSystems[0]['number_saving_account'] ?? null;
                $service = new EpargneTransactionService();
                $result = $service->checkInitTransactionProjectEpargne($code , ['tx_project_id' => $id, 'tx_type' => EpargneTransactionService::BUY_SAVING_PROJECT, "step_saving_project" => $model->getLastStep()->id ?? null]); 
                // if(true){
                if($result['data']){
                    $model->status = ProjetEpargne::STATUS_PENDING;
                    $model->save(false);

                }
                // throw new NotFoundHttpException("Project Inactif: $id");
            }
            $model->updateStatus();
        } catch (\Throwable $th) {
        }
        
        return $model;
    }
}

/**
 * CreateProjectAction handles creation of a new project.
 */
class CreateProjectAction extends BaseAction
{
    public function run()
    {
        $model = new $this->modelClass();
        $params = Yii::$app->getRequest()->getBodyParams();
        if (empty($params)) {
            $params = Yii::$app->getRequest()->post();
        }
        $form = $model->formName();
        if (isset($params[$form])) {
            $model->load($params, $form);
        } else {
            $model->load($params, '');
        }
        if ($model->save()) {
            Yii::$app->getResponse()->setStatusCode(201);
            return $model;
        }
        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to create the project for unknown reasons.');
        }
        return $model;
    }
}

/**
 * UpdateProjectAction updates an existing project record.
 */
class UpdateProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        $params = Yii::$app->getRequest()->getBodyParams();
        if (empty($params)) {
            $params = Yii::$app->getRequest()->post();
        }
        $form = $model->formName();
        if (isset($params[$form])) {
            $model->load($params, $form);
        } else {
            $model->load($params, '');
        }
        if ($model->save()) {
            return $model;
        }
        if (!$model->hasErrors()) {
            throw new ServerErrorHttpException('Failed to update the project for unknown reasons.');
        }
        return $model;
    }
}

/**
 * DisableProjectAction marks a project as inactive.
 */
class DisableProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        $model->status = 0;
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to disable the project for unknown reasons.');
    }
}

/**
 * EnableProjectAction reactivates a previously disabled project.
 */
class EnableProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        $model->status = 1;
        if ($model->save(false, ['status'])) {
            return $model;
        }
        throw new ServerErrorHttpException('Failed to enable the project for unknown reasons.');
    }
}

/**
 * ListDisabledProjectsAction lists projects marked as inactive.
 */
class ListDisabledProjectsAction extends BaseAction
{
    public function run()
    {
        $query = $this->modelClass::find()
            ->where(['status' => 0]);
        return $this->prepareDataProvider($query);
    }
}

/**
 * SearchProjectsAction filters projects by name or code.
 */
class SearchProjectsAction extends BaseAction
{
    public function run($q = null)
    {
        $query = $this->modelClass::find();
        if ($q !== null) {
            $query->andWhere(['or', ['like', 'name', $q], ['like', 'code', $q]]);
        }
        return $this->prepareDataProvider($query);
    }
}

/**
 * StatusProjectAction returns project progression metrics.
 */
class StatusProjectAction extends BaseAction
{
    public function run($id)
    {
        $model = $this->modelClass::findOne(['id' => $id]);
        if (!$model) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        return $model; // includes computed fields like solde_disponible, targetAmount fileciteturn23file0
    }
}

/**
 * ProjectTransactionsAction lists transactions of a project.
 */
class ProjectTransactionsAction extends BaseAction
{
    public function run($id)
    {
        $project = ProjetEpargne::findOne(['id' => $id]);
        if (!$project) {
            throw new NotFoundHttpException("Project not found: $id");
        }
        $query = $project->getPayerEpargnes();
        return $this->prepareDataProvider($query);
    }
}
