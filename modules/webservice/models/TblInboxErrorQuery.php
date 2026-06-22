<?php

namespace app\modules\webservice\models;

/**
 * This is the ActiveQuery class for [[TblInboxError]].
 *
 * @see TblInboxError
 */
class TblInboxErrorQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblInboxError[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblInboxError|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
