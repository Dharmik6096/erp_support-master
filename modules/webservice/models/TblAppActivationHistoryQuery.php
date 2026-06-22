<?php

namespace app\modules\webservice\models;

/**
 * This is the ActiveQuery class for [[TblAppActivationHistaory]].
 *
 * @see TblAppActivationHistaory
 */
class TblAppActivationHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblAppActivationHistaory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblAppActivationHistaory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
