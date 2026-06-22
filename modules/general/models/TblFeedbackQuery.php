<?php

namespace app\modules\general\models;

/**
 * This is the ActiveQuery class for [[TblFeedback]].
 *
 * @see TblFeedback
 */
class TblFeedbackQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblFeedback[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblFeedback|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
