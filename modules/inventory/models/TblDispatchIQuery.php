<?php

namespace app\modules\inventory\models;

/**
 * This is the ActiveQuery class for [[TblDispatchImport]].
 *
 * @see TblDispatchImport
 */
class TblDispatchIQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblDispatchImport[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblDispatchImport|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
