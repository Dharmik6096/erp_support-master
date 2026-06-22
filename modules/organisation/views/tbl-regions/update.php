<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocations */

$this->title = Yii::t('app', 'Update Region');
$this->params['backUrl'] = Url::to(['/organisation/tbl-regions/index']);
?>
<div class="tbl-locations-update">

    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'edit'
    ])
    ?>

</div>
