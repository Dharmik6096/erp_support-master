<?php

namespace app\modules\organisation\models;

/**
 * This is the ActiveQuery class for [[TblRegions]].
 *
 * @see TblRegions
 */
class TblRegionsQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblRegions[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblRegions|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
