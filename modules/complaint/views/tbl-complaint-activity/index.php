<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $searchModel app\modules\complaint\models\TblComplaintActivitySearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

//$this->title = Yii::t('app', 'Complaint Activities for Complaint Code: ') . $searchModel->complaint_code;
//$this->params['breadcrumbs'][] = $this->title;

$this->title = Yii::t('app', 'Complaint Activities');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint-detail/view', 'id' => $searchModel->complaint_code]);

?>
<div class="tbl-complaint-activity-index">
    <?php $data = $dataProvider->getModels(); ?>
    
     <?= $this->render('_form', [
        'model' => $model, 'type' => 'create'
    ]); ?>
    
    <a data-toggle="collapse" data-target="#collapseOne"  title='Add Complaint Activity'
       href="javascript:void(0)" class="btn btn-fab btn-raised btn-danger add myButton">
        <i id="arrow" class="mdi-content-add"></i>
    </a> 
    <div id="jobBox assign-complaint" class="job-div widget shadow-z-1">
        <?=
        GridView::widget([
            'dataProvider' => $dataProvider,
            'filterModel' => $searchModel,
            'summary' => '',
            'columns' => [
                ['attribute' => 'complaint_remarks', 'filter' => false],
                ['attribute' => 'warranty_status', 'value' => function ($model) {
                        return Yii::$app->general->getforeignkey($model->warrantyStatus, 'field_value');
                    }, 'filter' => false],
                ['attribute' => 'status_datetime', 'value' => function($model) {
                        return Yii::$app->controls->view_date($model->status_datetime);
                    }, 'filter' => false],
                ['attribute' => 'complaint_status', 'value' => function ($model) {
                        return Yii::$app->general->getforeignkey($model->complaintStatus, 'field_value');
                    }, 'filter' => false],
                ['attribute' => 'user_code', 'value' => function ($model) {
                        return Yii::$app->general->getforeignkey($model->userCode, 'name');
                    }, 'filter' => false],
                ['attribute' => 'is_spare_required', 'value' => function ($model) {
                        return $model->is_spare_required == 1 ? 'Yes' : 'No';
                    }, 'filter' => false],
                ['attribute' => 'is_spare_changed', 'value' => function ($model) {
                        return $model->is_spare_changed == 1 ? 'Yes' : 'No';
                    }, 'filter' => false],
                ['attribute' => 'parent_item', 'value' => function ($model) {
                        return Yii::$app->general->getforeignkey($model->parentType, 'field_value');
                    }, 'filter' => false],
                ['attribute' => 'spare_item', 'value' => function ($model) {
                        return Yii::$app->general->getforeignkey($model->spareType, 'field_value');
                    }, 'filter' => false],
                ['attribute' => 'old_sr_no', 'filter' => false],
                ['attribute' => 'new_sr_no', 'filter' => false],
                ['attribute' => 'spare_detail', 'filter' => false],
            ],
        ]);
        ?>
    </div>
</div>