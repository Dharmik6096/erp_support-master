<?php

namespace app\modules\travel\models;

/**
 * This is the ActiveQuery class for [[TblTravelHistory]].
 *
 * @see TblTravelHistory
 */
class TblTravelHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblTravelHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblTravelHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
