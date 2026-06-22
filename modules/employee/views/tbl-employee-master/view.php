<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use yii\helpers\Url;
use app\modules\usermanagement\components\GhostHtml;

//use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\modules\employee\models\TblEmployeeMaster */


$this->title = Yii::t('app', 'Employee Details');
$this->params['backUrl'] = Url::to(['/employee/tbl-employee-master/index']);
?>
<div class="tbl-employee-master-view">
    <div class="block shadow-z-1 paddingview">        

        <?php
        if ($model->is_active == 1) {
            $options = [ 'data-target' => '#collapseOne', 'data-toggle' => 'collapse', 'class' => 'btn btn-fab btn-raised btn-danger add', 'id' => 'arrow'];
            echo GhostHtml::a_alert('<i class="mdi-navigation-more-vert" ></i>', ['#'], $options)
            ?> 
            <div class="actions text-right" id="actions">
                <!--'class'=>"shadow-z-1 action-lable",'class'=>'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary fa fa-pencil'   'class'=>"fa fa-pencil",-->

                <?php
                $options = ['title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => 'Update', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary'];
                echo GhostHtml::a('<i class="fa fa-pencil"></i>', ['/employee/tbl-employee-master/update', 'id' => $model->employee_code], $options);
                ?>  
            </div>
            <?php
        }
        ?>
        <div class="block-title">
            <h1> <?= $model->getAttributeLabel('employee_code') ?> : <?= Html::encode($model->employee_code) ?></h1>
        </div>

        <?=
        DetailView::widget([
            'model' => $model,
            'options' => ['class' => 'table table-vcenter user-view'],
            'attributes' => [
                [
                    'columns' => [
                        ['attribute' => 'full_name',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('full_name') . '"><i class="gi gi-user fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('full_name') . '</span><br/>' . $model->first_name . " " . $model->middle_name . " " . $model->last_name . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'department_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('department_code') . '"><i class="gi gi-building fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('department_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->departmentCode, 'field_value') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'designation_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('designation_code') . '"><i class="gi gi-group fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('designation_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->designationCode, 'field_value') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'user_type',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('user_type') . '"><i class="gi gi-user fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('user_type') . '</span><br/>' . $model->user_type . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [

                        ['attribute' => 'joining_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('joining_date') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('joining_date') . '</span><br/>' . Yii::$app->controls->view_date($model->joining_date) . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'contact_no_one',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('contact_no_one') . '"><i class="gi gi-earphone fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_no_one') . '</span><br/>' . $model->contact_no_one . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'contact_no_two',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('contact_no_two') . '"><i class="gi gi-earphone fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('contact_no_two') . '</span><br/>' . $model->contact_no_two . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'ref_code_hr',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('ref_code_hr') . '"><i class="gi gi-user fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('ref_code_hr') . '</span><br/>' . $model->ref_code_hr . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'org_master_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('org_master_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('org_master_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->branchCode, 'organisation_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'email_id',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('email_id') . '"><i class="gi gi-envelope fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('email_id') . '</span><br/>' . $model->email_id . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'gender_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('gender_code') . '"><i class="gi gi-user fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('gender_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->genderCode, 'field_value') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'religion_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('religion_code') . '"><i class="gi mdi-action-account-circle fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('religion_code'
                                    . '') . '</span><br/>' . Yii::$app->general->getforeignkey($model->religionCode, 'field_value') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [

                        ['attribute' => 'birth_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('birth_date') . '"><i class="fa fa-birthday-cake  fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('birth_date') . '</span><br/>' . Yii::$app->controls->view_date($model->birth_date) . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'blood_group_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('blood_group_code') . '"><i class="fa fa-medkit fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('blood_group') . '</span><br/>' . Yii::$app->general->getforeignkey($model->bloodGroupCode, 'field_value') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'aadhar_card_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('aadhar_card_no') . '"><i class="gi gi-nameplate fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('aadhar_card_no') . '</span><br/>' . $model->aadhar_card_no . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'pan_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('pan_no') . '"><i class="gi gi-nameplate fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('pan_no') . '</span><br/>' . $model->pan_no . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'bank_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('bank_code') . '"><i class="gi mdi-action-account-balance fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('bank_code') . '</span><br/>' . $model->bank_code . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'branch_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('branch_code') . '"><i class="gi gi-user mdi-action-account-balance fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('branch_code') . '</span><br/>' . $model->branch_code . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'bank_account_no',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('bank_account_no') . '"><i class="gi mdi-action-account-balance fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('bank_account_no') . '</span><br/>' . $model->bank_account_no . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'ifsc',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('ifsc') . '"><i class="gi mdi-action-account-balance fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('ifsc') . '</span><br/>' . $model->ifsc . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        ['attribute' => 'state_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('state_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('state_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->stateCode, 'state_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'district_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('district_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('district_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->districtCode, 'district_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'sub_district_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('sub_district_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('sub_district_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->subDistrictCode, 'sub_district_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
//                             Yii::$app->general->getforeignkey($model->subDistrcitCode, 'sub_district_name')
                        ],
                        ['attribute' => 'village_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('village_code') . '"><i class="gi gi-globe_af fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('village_code') . '</span><br/>' . Yii::$app->general->getforeignkey($model->villageCode, 'village_name') . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ]
                    ]
                ],
                [
                    'columns' => [

                        ['attribute' => 'location_code',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('location_code') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('location_code') . '</span><br/>' . $model->location_code . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'address',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('address') . '"><i class="gi gi-google_maps fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('address') . '</span><br/>' . $model->address . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'beneficiary_name',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('beneficiary_name') . '"><i class="gi gi-user fa-1halfx  text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('beneficiary_name') . '</span><br/>' . $model->beneficiary_name . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                        ['attribute' => 'leaving_date',
                            'format' => 'raw',
                            'label' => '<span title="' . $model->getAttributeLabel('leaving_date') . '"><i class="gi gi-calendar  fa-1halfx text-muted"></i></span>',
                            'value' => '<div class="detail-value"><span class="view-label">' . $model->getAttributeLabel('leaving_date') . '</span><br/>' . Yii::$app->controls->view_date($model->leaving_date) . '</div>',
                            'valueColOptions' => ['style' => 'width:20%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        [ 'format' => 'raw',
                            'label' => '<span title="Base Locations"><i class="gi gi-google_maps fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value fix-width"><span class="view-label">' . $model->getAttributeLabel('user_location_code') . '</span><br/>' . $model->baseLocation() . '</div>',
                            'valueColOptions' => ['style' => 'width:60%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
                [
                    'columns' => [
                        [ 'format' => 'raw',
                            'label' => '<span title="Organization"><i class="gi gi-globe_af fa-1halfx text-muted"></i> </span>',
                            'value' => '<div class="detail-value fix-width"><span class="view-label">' . 'Organization' . '</span><br/>' . $model->getOrgList() . '</div>',
                            'valueColOptions' => ['style' => 'width:60%'], 'labelColOptions' => ['style' => 'width:1%']
                        ],
                    ]
                ],
            ],
        ])
        ?>
        <div class="block shadow-z-1 paddingview"> 
            <div class="table table-vcenter user-view">
                <div class="block-title">
                    <h1>User Hirarchy Levels</h1>
                </div>
                <table class="table table-bordered table-striped kv-grid-table table-hover kv-table-wrap">                                            <thead>
                        <tr>
                            <th class="pl5 br0">Level</th>
                            <th class="br0">Role</th>
                        </tr>
                    </thead>
                    <tbody class="append_level">
                        <?php
                        if (!empty($userHirarchyLevel)) {
                            foreach ($userHirarchyLevel as $key => $detail) {
                                ?>
                                <tr class="<?= $key ?>">
                                    <td>Level <?= $detail->level ?></td>
                                    <td><?= $detail->role_id ?></td>
                                </tr>
                                <?php
                            }
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>