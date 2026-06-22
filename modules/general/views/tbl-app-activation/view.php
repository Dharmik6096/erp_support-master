<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\webservice\models\TblAppActivation */

$this->title = $model->activation_id;
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl App Activations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tbl-app-activation-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a(Yii::t('app', 'Update'), ['update', 'id' => $model->activation_id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a(Yii::t('app', 'Delete'), ['delete', 'id' => $model->activation_id], [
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
            'activation_id',
            'type',
            'code',
            'mobile_no',
            'imei_no',
            'orignating_timestamp',
            'posting_timestamp',
            'sms_sent',
            'sms_log',
            'otp_code',
            'token',
            'is_active',
            'is_delete',
            'updated_at',
            'is_expired',
            'expired_datetime',
            'device_id',
            'version_no',
            'identity_code',
            'language_code',
            'lat_long',
            'mobile_details',
        ],
    ]) ?>

</div>
