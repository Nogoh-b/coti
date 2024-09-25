<?php

namespace app\modules\v1\modules\member\controllers\actions;

use app\modules\v1\modules\association\models\PayerTontine;

use Yii;
class TransactionStructureAction extends \app\modules\v1\base\BaseAction
{
    
        public function run($id,$userId)
        {
            if(is_integer($userId) AND is_integer($id)){
                $query = "SELECT payer_tontine.status,payer_tontine.createdAt,payer_tontine.updatedAt,payer_tontine.reference,payer_tontine.amount, payer_tontine.memberId,payer_tontine.tontineId
                        FROM payer_tontine
                        INNER JOIN tontines ON payer_tontine.tontineId=tontines.id
                        WHERE payer_tontine.status='SUCCESSFULL' AND payer_tontine.memberId={$userId}AND tontines.id
                        in (SELECT tontines.id FROM tontines INNER JOIN associations ON (associations.id={$id} AND tontines.associationId=associations.id AND tontines.status =1))
                        order by payer_tontine.createdAt DESC";
                $data= PayerTontine::findBySql($query);
                return $this->PrepareDataProvider($data);
            }
            return $this->Unauthorize('YOU ARE NOT ALLOW TO PERFORM THIS ACTION : userId or id must be integer');

            
    
        }
    
}
