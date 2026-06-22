<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\organisation\models\TblLocations */

$this->title = Yii::t('app', 'Create Region');
$this->params['backUrl'] = Url::to(['/organisation/tbl-regions/index']);
?>
<div class="tbl-locations-create">

    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'create'
    ])
    ?>

</div>

