<?php

use yii\helpers\Html;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblOrganisationMaster */
$this->title = Yii::t('app', 'Update Organization Master');
$this->params['backUrl'] = Url::to(['/organisation/tbl-organisation-master/index']);

//$this->title = Yii::t('app', 'Update Tbl Organization Master: ' . $model->org_master_code, [
//            'nameAttribute' => '' . $model->org_master_code,
//        ]);
//$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Tbl Organization Masters'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->org_master_code, 'url' => ['view', 'id' => $model->org_master_code]];
//$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="tbl-employee-master-update">



    <?=
    $this->render('_form', [
        'model' => $model, 'type' => 'edit'
    ])
    ?>

</div>

