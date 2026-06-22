<?php

use yii\helpers\Html;
use yii\helpers\Url;


/* @var $this yii\web\View */
/* @var $model app\modules\complaint\models\TblComplaintActivity */



$this->title = Yii::t('app', 'Create Complaint Activity');
$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint-activity/index', 'complaint_code' => $model->complaint_code, 'complaint_detail_code' => $model->complaint_detail_code]);
?>
<div class="tbl-complaint-activity-create">

  

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
