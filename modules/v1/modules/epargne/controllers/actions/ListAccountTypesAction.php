<?php
namespace app\modules\v1\modules\epargne\controllers\actions\epargne;

use yii\data\ArrayDataProvider;
use app\modules\v1\base\BaseAction;
use app\modules\v1\modules\epargne\models\EpargneAccount;

class ListAccountTypesAction extends BaseAction
{
    /**
     * Récupère les types de compte distincts et retourne un DataProvider.
     *
     * @return ArrayDataProvider
     */
    public function run()
    {
        // on sélectionne uniquement le champ "type" en distinct
        $rows = EpargneAccount::find()
            ->select(['type'])
            ->distinct()
            ->asArray()
            ->all();

        // on en extrait le simple tableau de chaînes
        $types = array_column($rows, 'type');

        // prepareDataProvider crée un ArrayDataProvider avec pagination par défaut
        return $this->prepareDataProvider($types);
    }
}
