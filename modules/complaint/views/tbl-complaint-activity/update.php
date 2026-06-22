<?php

use yii\helpers\Html;
use yii\helpers\url;

/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintActivity */

//$this->title = Yii::t('app', 'Update Tbl Complaint Activity: ' . $model->complaint_activity_code, [
//    'nameAttribute' => '' . $model->complaint_activity_code,
//]);
//$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Complaint Activities'), 'url' => ['index']];
//$this->params['breadcrumbs'][] = Yii::t('app', 'Update');

$this->params['breadcrumbs'][] = ['label' => $model->complaint_activity_code, 'url' => ['view', 'id' => $model->complaint_activity_code]];
$this->title = Yii::t('app', 'Update Complaint Activity');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint-activity/index']);
?>
<div class="tbl-complaint-activity-update">
    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'edit'
    ])
    ?>

</div>
