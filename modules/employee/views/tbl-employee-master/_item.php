<?php

use yii\helpers\Html;
use yii\helpers\Url;
use webvimark\modules\UserManagement\components\GhostHtml;
?>
<!--<div id="productList" class="list-view">-->
<!--<div class="items">-->

<div class="view media col-sm-6 col-lg-4 job_container">
    <div class="widget display-table shadow-z-1 text-center">
        <div class="view-info text-left">
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('employee_code') ?>: </b><?= html::encode($model->employee_code) ?>
            </div> 
            <?php
            $fullname = $model->first_name . ' ' . $model->middle_name . ' ' . $model->last_name;
            $full_name = strlen($fullname) >= 17 ? substr($fullname, 0, 17) . '...' : $fullname;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('full_name') ?>: </b><span  title='<?= $fullname ?>'><?= html::encode($full_name) ?></span>
            </div>   
            <?php /*
              <?php
              $depart = Yii::$app->general->getforeignkey($model->departmentCode, 'field_value');
              $depart_name = strlen($depart) >= 22 ? substr($depart, 0, 22) . '...' : $depart;
              ?>
              <div class="col-md-12">
              <b><?= $model->getAttributeLabel('department_code') ?>: </b><span  title='<?= $depart ?>'><?= html::encode($depart_name) ?></span>
              </div>
              <?php
              $desig = Yii::$app->general->getforeignkey($model->designationCode, 'field_value');
              $desig_name = strlen($desig) >= 5 ? substr($desig, 0, 5) . '...' : $desig;
              ?>
              <div class="col-md-6">
              <b><?= $model->getAttributeLabel('designation_code') ?>: </b><span  title='<?= $desig ?>'><?= html::encode($desig_name) ?></span>
              </div>

             */ ?>
            <?php
            $organisation = Yii::$app->general->getforeignkey($model->branchCode, 'organisation_name');
            $orgn_name = strlen($organisation) >= 17 ? substr($organisation, 0, 17) . '...' : $organisation;
            ?>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('ref_code_hr') ?>: </b><?= html::encode($model->ref_code_hr) ?>
            </div>
            <div class="col-md-12">
                <b><?= $model->getAttributeLabel('org_master_code') ?>: </b><span  title='<?= $organisation ?>'><?= html::encode($orgn_name) ?></span>
            </div>
        </div>
        <div class="push-bit-top action-btn-gorup col-sm-12">

            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'View', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success pull-left'];
            echo GhostHtml::a('<i class="fa fa-search"></i>', ['/employee/tbl-employee-master/view', 'id' => $model->employee_code], $options)
            ?>
            <?php
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Edit', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary pull-center'];
            echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/employee/tbl-employee-master/update', 'id' => $model->employee_code], $options)
            ?>
            <?php
            $userCode = Yii::$app->general->getforeignkey($model->empUserCode, 'id');
            $class = $userCode != '' && $userCode != 'N/A' ? '' : 'disabled';
            $options = ['data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Organization', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-danger pull-right ' . $class];
            echo GhostHtml::a('<i class="fa fa-link"></i>', ['/usermanagement/user/organization-map', 'id' => $userCode, 'backUrl' => '/employee/tbl-employee-master/index'], $options)
            ?>
        </div>
    </div>
</div>
<!--</div>
</div>-->