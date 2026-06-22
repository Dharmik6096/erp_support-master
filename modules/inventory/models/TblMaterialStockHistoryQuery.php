<?php

namespace app\modules\inventory\models;

/**
 * This is the ActiveQuery class for [[TblMaterialStockHistory]].
 *
 * @see TblMaterialStockHistory
 */
class TblMaterialStockHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblMaterialStockHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialStockHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
