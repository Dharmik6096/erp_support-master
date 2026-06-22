<?php

namespace app\modules\inventory\models;

/**
 * This is the ActiveQuery class for [[TblDispatchVlccHistory]].
 *
 * @see TblDispatchVlccHistory
 */
class TblDispatchVlccHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblDispatchVlccHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblDispatchVlccHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
