<?php

namespace app\models;

/**
 * This is the ActiveQuery class for [[\app\modules\v1\modules\association\models\TontineAutoPay]].
 *
 * @see \app\modules\v1\modules\association\models\TontineAutoPay
 */
class TontineAutoPayQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return \app\modules\v1\modules\association\models\TontineAutoPay[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return \app\modules\v1\modules\association\models\TontineAutoPay|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
