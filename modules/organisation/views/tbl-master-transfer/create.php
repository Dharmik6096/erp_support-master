<?php

use yii\helpers\Url;

$this->title = Yii::t('app', 'Create Party Tranfer');
$this->params['backUrl'] = Url::to(['/organisation/tbl-master-transfer/index']);
?>
<div class="tbl-locations-create">

    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'create'
    ])
    ?>

</div>
