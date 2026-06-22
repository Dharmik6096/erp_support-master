<?php

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Create Bulk Notification');
$this->params['backUrl'] = Url::to(['/sms/tbl-bulk-notification/index']);
?>
<div class="tbl-bulk-notification-create">
    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'create'
    ])
    ?>

</div>
