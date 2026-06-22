<?php

namespace app\modules\inventory\models;

/**
 * This is the ActiveQuery class for [[TblDispatchDetailVlcc]].
 *
 * @see TblDispatchDetailVlcc
 */
class TblDispatchDetailVlccQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblDispatchDetailVlcc[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblDispatchDetailVlcc|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
