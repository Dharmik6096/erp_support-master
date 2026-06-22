<?php

namespace app\modules\organisation\models;

/**
 * This is the ActiveQuery class for [[TblLocationsHistory]].
 *
 * @see TblLocationsHistory
 */
class TblLocationsHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblLocationsHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblLocationsHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
