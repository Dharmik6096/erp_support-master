<?php

use yii\widgets\ListView;
use app\modules\usermanagement\components\GhostHtml;

$this->title = Yii::t('app', 'Accept Material List');
?>
<div class="tbl-employee-master-index">
    <?php
    $options = ['data-toggle' => 'collapse', 'data-target' => '#collapseOne', 'title' => 'Accept Material', 'class' => 'btn btn-fab btn-raised btn-danger add myButton'];
    ?>
    <?= GhostHtml::a('<i id="arrow" class="mdi-content-add"></i>', ['/inventory/tbl-material-inventory/create'], $options); ?>
</div>
<?php
//ListView::widget([
//    'dataProvider' => $dataProvider,
//    'itemView' => '_item',
//    'summary' => '',
//]);
?>






