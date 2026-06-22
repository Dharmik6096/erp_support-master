<?php

namespace app\modules\general\models;

/**
 * This is the ActiveQuery class for [[TblInquiry]].
 *
 * @see TblInquiry
 */
class TblInquiryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblInquiry[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblInquiry|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
