<?php

namespace app\modules\inventory\models;

/**
 * This is the ActiveQuery class for [[TblMaterialDispatch]].
 *
 * @see TblMaterialDispatch
 */
class TblMaterialDispatchQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblMaterialDispatch[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialDispatch|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
