<?php

namespace app\modules\organisation\models;

/**
 * This is the ActiveQuery class for [[TblRegionsHistory]].
 *
 * @see TblRegionsHistory
 */
class TblRegionsHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblRegionsHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblRegionsHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
