<?php

use yii\helpers\Url;
?>
<table cellpadding='5'  cellspacing='0'>
    <thead>
        <tr>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc'><?= '#'; ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('org_master_code'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('from_date'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('to_date'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('purpose'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('region_code'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('travelling_mode'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('priority'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('substitute'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('is_visited'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('remarks'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('status_remarks'); ?></th>
            <th style='background: #ddd; text-align: left; border: 1px solid #ccc; border-left: 0px'><?= $tripTransaction->getAttributeLabel('action'); ?></th>
        </tr>
    </thead>
    <tbody>
        <?php
        $i = 1;
        foreach ($tripTransactionData as $model) {
            ?>
            <tr>
                <td style='border: 1px solid #ccc; border-top:0px;'><?= $i ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= $model->getPartyName() ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= Yii::$app->controls->view_date($model->from_date) ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= Yii::$app->controls->view_date($model->to_date) ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= $model->purpose ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= !empty(Yii::$app->general->getGeneralMasterName($model->region_code)) ? Yii::$app->general->getGeneralMasterName($model->region_code) : Yii::$app->general->getforeignkey($model->regionCode, 'region_name') ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= Yii::$app->general->getGeneralMasterName($model->travelling_mode) ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= Yii::$app->general->getforeignkey($model->priorityType, 'field_value') ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= Yii::$app->general->getforeignkey($model->user, 'name') ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= $model->is_visited == 1 ? Yii::t('app', 'Yes') : Yii::t('app', 'No') ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= $model->remarks ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><?= $model->status_remarks ?></td>
                <td style='border: 1px solid #ccc; border-top:0px; border-left: 0px'><a href='<?= Url::to(['/trip/tbl-trip-request/approve-reject-trip', 'trip_detail_code' => $model->trip_detail_code]) ?>'>&check;</a></td>
            </tr>
            <?php
            $i++;
        }
        ?>
    </tbody>
</table>
