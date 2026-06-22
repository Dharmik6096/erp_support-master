<?php

namespace app\modules\organisation\models;

/**
 * This is the ActiveQuery class for [[TblOrganisationMasterHistory]].
 *
 * @see TblOrganisationMasterHistory
 */
class TblOrganisationMasterHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblOrganisationMasterHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblOrganisationMasterHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
