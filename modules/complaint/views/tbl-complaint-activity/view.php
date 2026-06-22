<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintActivity */

$this->title = $model->complaint_activity_code;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Complaint Activities'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-complaint-activity-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->complaint_activity_code], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->complaint_activity_code], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => Yii::t('app', 'Are you sure you want to delete this item?'),
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'complaint_activity_code',
            'complaint_detail_code',
            'complaint_code',
            'complaint_remarks',
            'warranty_status',
            'status_datetime',
            'complaint_status',
            'user_code',
            'is_spare_required',
            'is_spare_changed',
            'parent_item',
            'spare_item',
            'old_sr_no',
            'new_sr_no',
            'spare_detail',
            'created_at',
            'created_by',
            'updated_at',
            'updated_by',
        ],
    ]) ?>

</div>
