<?php

namespace app\modules\inventory\models;

/**
 * This is the ActiveQuery class for [[TblDispatchVlcc]].
 *
 * @see TblDispatchVlcc
 */
class TblDispatchVlccQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblDispatchVlcc[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblDispatchVlcc|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
