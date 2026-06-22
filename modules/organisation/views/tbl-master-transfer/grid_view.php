<div class="block shadow-z-1 paddingview hide_search_filter">
    <?php
    $attribute = [
        ['attribute' => 'master_type', 'enableSorting' => false],
        ['attribute' => 'transfer_type', 'enableSorting' => false],
        ['attribute' => 'invoice_no', 'enableSorting' => false],
        ['attribute' => 'old_project_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::t('app', Yii::$app->general->getforeignkey($model->oldProjectCode, 'project_name'));
            }],
        ['attribute' => 'old_org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::t('app', Yii::$app->general->getforeignkey($model->oldOrgMasterCode, 'organisation_name'));
            }],
        ['attribute' => 'new_project_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::t('app', Yii::$app->general->getforeignkey($model->newProjectCode, 'project_name'));
            }],
        ['attribute' => 'new_org_master_code', 'enableSorting' => false, 'value' => function($model) {
                return Yii::t('app', Yii::$app->general->getforeignkey($model->newOrgMasterCode, 'organisation_name'));
            }],
        ['attribute' => 'wef_date', 'enableSorting' => false, 'value' => function($model) {
                return Yii::$app->controls->view_date($model->wef_date);
            }],
        ['attribute' => 'update_transaction', 'value' => function($model) {
                return !empty(Yii::$app->dropdown->getRecords('boolean_value')['data'][$model->update_transaction]) ? Yii::$app->dropdown->getRecords('boolean_value')['data'][$model->update_transaction] : 'N/A';
            }, 'enableSorting' => false],
    ];
    $grid_option = [
        'id' => 'transfer-detail',
        'url' => 'delete',
        'attributes' => $attribute,
        'active_column' => false,
    ];
    Yii::$app->grid->bind($dataProvider, $searchModel, $grid_option);
    ?>
</div>
