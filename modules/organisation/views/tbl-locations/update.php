<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocations */

$this->title = Yii::t('app', 'Update Location');
$this->params['backUrl'] = Url::to(['/organisation/tbl-locations/index']);
?>
<div class="tbl-locations-update">

    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'edit'
    ])
    ?>

</div>
