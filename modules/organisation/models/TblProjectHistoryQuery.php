<?php

namespace app\modules\organisation\models;

/**
 * This is the ActiveQuery class for [[TblProjectHistory]].
 *
 * @see TblProjectHistory
 */
class TblProjectHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblProjectHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblProjectHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
