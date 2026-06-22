<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\inventory\models\TblDispatchMaster */

$this->title = Yii::t('app', 'Update Bulk Notification');
?>
<div class="tbl-dispatch-master-update">
    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'edit'
    ])
    ?>

</div>
