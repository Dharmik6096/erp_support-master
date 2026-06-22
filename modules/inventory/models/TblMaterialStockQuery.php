<?php

namespace app\modules\inventory\models;

/**
 * This is the ActiveQuery class for [[TblMaterialStock]].
 *
 * @see TblMaterialStock
 */
class TblMaterialStockQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblMaterialStock[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialStock|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
