<?php

use webvimark\modules\UserManagement\components\GhostHtml;
?>
<!--<div class=""><h4><?= Yii::t('app', 'Trip Transaction Details') ?></h4></div>-->
<div class="modal modal-default fade" id="ViewTripTransactionDetailsModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= Yii::t('app', 'Trip Transaction Detail') ?></h4>
            </div>
            <!--<div class="col-sm-12">-->
            <h4 class="padding-5-10 mb0 mt0 modal-popup-header"><?= Yii::t('app', 'Participant Details') ?></h4>
            <div class='padding-5-10 hide_kv-panel-before hide-grid-filters'>
                <?php
                $attribute = [
                        ['attribute' => 'contact_person', 'enableSorting' => false, 'filter' => false],
                        ['attribute' => 'designation', 'enableSorting' => false, 'filter' => false],
                        ['attribute' => 'mobile_no', 'enableSorting' => false, 'filter' => false],
                        ['attribute' => 'email', 'enableSorting' => false, 'filter' => false],
                ];
                $array = [];
                $array['id'] = 'trip-transaction-detail-participant-grid';
                $array['attributes'] = $attribute;
                $array['active_column'] = false;
                $grid_option = $array;
                Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
                ?>
            </div>
            <!--            </div>
                        <div class="col-sm-12">-->
            <h4 class="padding-5-10 mb0 mt0 modal-popup-header"><?= Yii::t('app', 'MOM') ?></h4>
            <div class='padding-5-10 hide_kv-panel-before hide-grid-filters'><?php
                $attribute = [];
                $attribute = [
                        ['attribute' => 'mom', 'enableSorting' => false, 'filter' => false],
                        ['attribute' => 'responsibility', 'enableSorting' => false, 'filter' => false],
                        ['attribute' => 'action_taken_by', 'value' => function($model) {
                            return Yii::$app->general->getforeignkey($model->user, 'name');
                        }, 'enableSorting' => false, 'filter' => false],
                ];
                $array = [];
                $array['id'] = 'trip-transaction-detail-mom-grid';
                $array['attributes'] = $attribute;
                $array['active_column'] = false;
                $grid_option = $array;
                Yii::$app->grid->bind($txnDataProvider, $txnSearchModel, $grid_option);
                ?>

            </div>
            <!--</div>-->
        </div>
    </div>
</div>