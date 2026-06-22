<?php

namespace app\modules\usermanagement\models;

/**
 * This is the ActiveQuery class for [[TblUserOrganizationMappingHistory]].
 *
 * @see TblUserOrganizationMappingHistory
 */
class TblUserOrganizationMappingHistoryQuery extends \yii\db\ActiveQuery
{
    /*public function active()
    {
        return $this->andWhere('[[status]]=1');
    }*/

    /**
     * {@inheritdoc}
     * @return TblUserOrganizationMappingHistory[]|array
     */
    public function all($db = null)
    {
        return parent::all($db);
    }

    /**
     * {@inheritdoc}
     * @return TblUserOrganizationMappingHistory|array|null
     */
    public function one($db = null)
    {
        return parent::one($db);
    }
}
