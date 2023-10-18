<?php

namespace app\modules\v1\modules\association\controllers\actions\tontine\document;

use app\modules\v1\modules\association\models\DocumentTontine;
use app\modules\v1\modules\association\models\Tontines;

class AddAction extends \app\modules\v1\base\BaseAction
{
    public function run()
    {
        $tontineId = \Yii::$app->request->getBodyParam('tontineId');
        if ($tontineId && isset($_FILES['file'])) { // Si le formulaire est envoyé
            $post = Tontines::findOne(['id' => $tontineId]);
            $fichier_temp = $_FILES['file']['tmp_name'];
            // lever une exception à ce niveau
            $totalFileSend = count($fichier_temp);
            for ($i = 0; $i < $totalFileSend; $i++) {
                $documentTontine = new DocumentTontine();
                $documentTontine->tontineId = $tontineId;
                // upload du fichier encours dans le tableau $fichier_temp
                $data = $post->saveFile($i,'file');
                $documentTontine->file = $data['name'];
                $documentTontine->width = $data['width'];
                $documentTontine->height = $data['height'];
                $documentTontine->save(false);
            }
            return $post;
        }
        return $this->serverError();
    }
}
