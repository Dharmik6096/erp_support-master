<?php

namespace app\modules\complaint\models;

/**
 * This is the ActiveQuery class for [[TblMobileComplaint]].
 *
 * @see TblMobileComplaint
 */
class TblMobileComplaintQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblMobileComplaint[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblMobileComplaint|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
