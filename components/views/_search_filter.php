<?php

use app\components\SearchFilter;
use yii\helpers\Html;
use yii\web\View;
use app\modules\usermanagement\components\GhostHtml;
use yii\helpers\Url;

$this->params['searchFilter'] = true;
?>
<?php
$model_class = (new \ReflectionClass($model))->getShortName();
$field_class = strtolower($model_class);
$filter_model = new SearchFilter();
$filter_data = $filter_model->getRecord($model_class);
$title = str_replace("List", "", $this->title);
?>
<div class="modal modal-default fade" id="SearchModal" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×  </button>
                <h4 class="modal-title" id="myModalLabel"><?= 'Search ' . $title ?></h4>
            </div>
            <?php if (!empty($filter_data)) { ?>
                <div class="block shadow-z-1 paddingview search-filters">
                    <div class="row panel-body">
                        <?php
                        $aciton = isset($filter_data['action']) ? $filter_data['action'] : ['index'];
                        $method = isset($filter_data['method']) ? $filter_data['method'] : 'get';
                        $filters = $filter_data['filter'];
                        $count = count($filters);
                        if (!empty($filters) && in_array(Yii::$app->controller->action->id, $aciton) && !in_array(Yii::$app->controller->module->id, ['report', 'jasperreports'])) {
                            $f_cnt = 0;
                            $aciton = [Yii::$app->controller->action->id];
                            $form = \yii\widgets\ActiveForm::begin([
                                        'options' => [
                                            'id' => 'search-filters',
                                            'field-class' => 'form-group col-sm-3'
                                        ],
                                        'action' => $aciton,
                                        'method' => $method,
                            ]);
                            ?>

                            <div class='col-sm-12 label-mb0'>
                                <?php
                                foreach ($filters as $key => $value) {
                                    if ($f_cnt % 2 == 0) {
                                        ?>
                                        <?php
                                    }
                                    $value_array = explode(':', $value);
                                    $value = $value_array[0];

                                    if (!empty($value_array[1]) && in_array($value_array[1], array('dropdown'))) {
                                        $flag = explode('###', $value_array[0]);
                                        $icon = !empty($flag[1]) ? $flag[1] : 'fa fa-group fa-1halfx text-muted';
                                        $lable = !empty($value_array[2]) ? $value_array[2] : $flag[0];
                                        Yii::$app->dropdown->dropdown($flag[0], $model, $form, $icon, 'col-md-6', $model->getAttributeLabel($lable), false, $lable, TRUE);
                                        $f_cnt++;
                                        continue;
                                    }

                                    if (in_array($value, array('f_from_date', 'f_to_date'))) {
                                        $request = Yii::$app->request->queryParams;
                                        $model->$value = !empty($model->$value) ? $model->$value : NULL;

                                        $f_cnt++;
                                        ?>
                                        <div class="col-sm-6">
                                            <?= Yii::$app->controls->date($model, $form, $value, 'form-control-wrapper form-group col-sm-3', false, false, false, false, false, false, $value); ?>
                                        </div>
                                        <?php
                                        continue;
                                    }
                                    if (isset($value_array[1]) && $value_array[1] == 'general' && isset($value_array[2])) {
                                        $flag = $value_array[2];
                                        echo Yii::$app->dropdown->generalMaster($flag, $model, $form, $value, 'fa fa-filter fa-1halfx text-muted', 'col-md-6');
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('user_code'))) {
                                        if (isset($value_array[1]) && $value_array[1] == 'org_master_code') {
                                            $depends = $field_class . '-org_master_code';
                                            if (isset($value_array[2])) {
                                                echo Html::hiddenInput('user_filter', true, ['id' => $field_class . '-user_filter']);
                                                $depends .= ',' . $field_class . '-user_filter';
                                            }
                                            echo Yii::$app->dropdown->orgUser($model, $form, $depends, 'user_code', false, false, 'form-group col-sm-6', 'fa fa-user fa-1halfx text-muted', 'Select User');
                                        } else
//                                        if (in_array('f_project_code', $filters)) {
//                                            $depends = $field_class . '-f_project_code';
                                            Yii::$app->dropdown->OrganizationUser($model, $form, $value, 'Select User', 'fa fa-user fa-1halfx text-muted', 'form-group col-md-6', false, false);
//                                            Yii::$app->dropdown->projectUser($model, $form, $depends, $value, false, false, 'form-group col-sm-6', 'fa fa-user fa-1halfx text-muted');
//                                        } else {
                                        ?>
                                        <!--<div class="col-sm-6">-->
                                        <?php // Yii::$app->dropdown->dropdown('user', $model, $form, 'fa fa-user fa-1halfx text-muted', '', false, false, $value, true);  ?>
                                        <!--</div>-->
                                        <?php
//                                        }
                                        continue;
                                    }
                                    if (in_array($value, array('org_master_type'))) {
                                        ?>            
                                        <?= Yii::$app->dropdown->generalMaster('ORGANIZATION_TYPE', $model, $form, $value, 'gi  gi-building fa-1halfx text-muted', 'col-md-6', FALSE, 'org_master_type', 'master_code', 'PROJECT'); ?>

                                        <?php
                                        continue;
                                    }
                                    ?>

                                    <?php
                                    if (in_array($value, array('f_project_code'))) {
                                        Yii::$app->dropdown->dropdown('project', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-6', $model->getAttributeLabel('project_code'), false, $value);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('f_company_code'))) {
                                        if (in_array('f_project_code', $filters)) {
                                            $depends = $field_class . '-f_project_code';
                                            Yii::$app->dropdown->depend_dropdown('company', $model, $form, $depends, 'form-group col-md-6', false, $value, $depends);
                                        } else {
                                            Yii::$app->dropdown->orgDropdown($model, $form, $value, 'Select Company', 'fa fa-group fa-1halfx text-muted', 'form-group col-md-6', false, false, 'ORGANIZATION_TYPE', 'COMPANY');
                                        }
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('f_party_code'))) {
                                        $depends = $field_class . '-f_company_code';
                                        Yii::$app->dropdown->depend_dropdown('party', $model, $form, $depends, 'form-group col-md-6', false, $value, $depends);
                                        $f_cnt++;
                                        continue;
                                    }

                                    if (in_array($value, array('travel_code'))) {
                                        $depends = $field_class . '-user_code,' . $field_class . '-f_from_date,' . $field_class . '-f_to_date';
                                        echo Yii::$app->dropdown->travelDetail($model, $form, $depends, $value, false, false, 'form-group col-sm-6', 'fa fa-user fa-1halfx text-muted');
                                        $f_cnt++;
                                        continue;
                                    }
//                                    if (in_array($value, array('designation_code'))) {
//                                        echo Yii::$app->dropdown->generalMaster('designation', $model, $form, $value, 'gi  gi-group fa-1halfx text-muted', 'col-md-6');
//                                        $f_cnt++;
//                                    }
//                                    if (in_array($value, array('department_code'))) {
//                                        echo Yii::$app->dropdown->generalMaster('department', $model, $form, $value, 'gi  gi-building fa-1halfx text-muted', 'col-md-6');
//                                        $f_cnt++;
//                                    }
                                    if (in_array($value, array('vendor_type', 'user_type'))) {
                                        echo Yii::$app->dropdown->generalMaster('user_type', $model, $form, $value, 'fa fa-user fa-1halfx text-muted', 'col-md-6', false, '', 'field_value');
                                        $f_cnt++;
                                        continue;
                                    }
//                                    if (in_array($value, array('device_type'))) {
//                                        echo Yii::$app->dropdown->generalMaster('inquiry_type', $model, $form, $value, 'fa fa-cog fa-1halfx text-muted', 'col-md-6');
//                                        $f_cnt++;
//                                    }
//                                    if (in_array($value, array('complaint_at'))) {
//                                        echo Yii::$app->dropdown->generalMaster('complaint_at', $model, $form, $value, 'fa fa-building fa-1halfx text-muted', 'col-md-6');
//                                        $f_cnt++;
//                                    }

                                    if (in_array($value, array('username', 'full_name', 'project_name', 'location_name', 'organisation_name', 'region_name', 'field_value', 'mobile_no', 'ref_code_hr', 'sr_no', 'product_code', 'invoice_no', 'contact_no_one', 'item_code', 'complaint_code', 'installation_code', 'contact_person_no', 'ticket_no'))) {
                                        echo $form->field($model, $value, ['options' => ['class' => 'col-md-6'],
                                            'template' => '<div class="detail-icon"><i class="gi gi-user fa-1halfx text-muted"></i></div>{input}{error}{hint}'
                                        ])->textInput(['placeholder' => $model->getAttributeLabel($value), 'class' => 'form-control floating-label required'])->label(false);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('state_code'))) {
                                        echo Yii::$app->dropdown->dropdown('states', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-6', $model->getAttributeLabel('state_code'), false, 'state_code');
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('district_code'))) {
                                        $depends = $field_class . '-state_code';
                                        Yii::$app->dropdown->depend_dropdown('district', $model, $form, $depends, 'form-group col-md-6', false, $value, $depends, false);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('org_master_code'))) {
                                        echo Html::hiddenInput('branch_code', 228, ['id' => 'branch_code']);
                                        echo Yii::$app->dropdown->depend_dropdown('party', $model, $form, 'branch_code', 'form-group col-md-6', FALSE, $value, '', FALSE, 'gi gi-globe_af fa-1halfx text-muted', 'Select Branch');

                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('to_org_master_code'))) {
                                        echo Yii::$app->dropdown->orgDropdown($model, $form, $value, 'Select To Organisation', 'fa fa-group fa-1halfx text-muted', 'form-group col-md-6', false, FALSE, 'ORGANIZATION_TYPE', 'PARTY');
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('to_user_code'))) {
                                        $depends = $field_class . '-to_org_master_code';
                                        echo Yii::$app->dropdown->orgUser($model, $form, $depends, 'to_user_code', false, false, 'form-group col-sm-6', 'fa fa-user fa-1halfx text-muted', 'Select To User');
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('status'))) {
                                        echo Yii::$app->dropdown->generalMaster('trip_status', $model, $form, $value, 'fa fa-cog fa-1halfx text-muted', 'col-sm-6', false, '', 'master_code')->label(FALSE);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('region_code'))) {
                                        echo Yii::$app->dropdown->dropdown('region', $model, $form, 'gi gi-globe_af fa-1halfx text-muted', 'col-md-6', FALSE, false, 'region_code', TRUE);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('master_type'))) {
                                        Yii::$app->dropdown->dropdown('master_type', $model, $form, 'gi  gi-building fa-1halfx text-muted', 'col-md-6', $model->getAttributeLabel('master_type'), false, $value, TRUE);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('table_name'))) {
                                        Yii::$app->dropdown->dropdown('table_name', $model, $form, 'gi gi-building fa-1halfx text-muted', 'col-md-6', $model->getAttributeLabel('table_name'), false, $value, TRUE);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('app_type'))) {
                                        Yii::$app->dropdown->dropdown('app_type', $model, $form, 'gi gi-building fa-1halfx text-muted', 'col-md-6', $model->getAttributeLabel('app_type'), false, $value, TRUE);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('product_type'))) {
                                        Yii::$app->dropdown->dropdownStatic('type', $model, $form, 'gi gi-cog fa-1halfx text-muted col-md-6', false, false);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('active_status'))) {
                                        Yii::$app->dropdown->dropdownStatic('active_status', $model, $form, 'gi gi-cog fa-1halfx text-muted col-md-6', false, false);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('update_status'))) {
                                        Yii::$app->dropdown->dropdownStatic('update_status', $model, $form, 'col-md-6', false, false);
                                        $f_cnt++;
                                        continue;
                                    }
                                    if (in_array($value, array('master_types'))) {
                                        Yii::$app->dropdown->dropdown('master_types', $model, $form, 'gi gi-building fa-1halfx text-muted', 'col-md-6', $model->getAttributeLabel('machine_type'), false, $value, TRUE);
                                        $f_cnt++;
                                        continue;
                                    }


                                    //                                    if (in_array($value, array('product_code'))) {
                                    //                                        echo Yii::$app->dropdown->generalMaster('machine_type', $model, $form, 'product_code', 'fa fa-cog fa-1halfx text-muted', 'col-md-6', false, 'product_code');
                                    //                                        echo Yii::$app->dropdown->generalMaster('spare_type', $model, $form, 'spare_type', 'fa fa-cogs fa-1halfx text-muted', 'col-md-6', false, 'spare_type');
                                    //                                        $f_cnt++;
                                    //                                    }
                                    ?>
                                <?php } ?>
                            </div>
                            <div class="col-sm-12 clearfix">
                                <?php
                                $module = Yii::$app->controller->module->id;
                                $controller = Yii::$app->controller->id;
                                $url = '/' . $module . '/' . $controller . '/index';
                                ?>
                                <?= Html::submitButton(Yii::t('app', 'search'), ['class' => 'btn btn-primary btn-search mt20 ml15']) ?>
                                <?= GhostHtml::a('Reset Filter', [$url], ['class' => 'btn btn-primary btn-search mt20 ml5']) ?>
                            </div>
                            <?php \yii\widgets\ActiveForm::end(); ?>

                        <?php }
                        ?>
                    </div>
                </div>
            <?php }
            ?>
        </div>
    </div>
</div>

<?php
$script = "
    $(document).ready(function(){
        $(document).on('click','.search-modal',function(e){
            $('#SearchModal').modal('toggle'); 
        });
    });";
$this->registerJs($script, View::POS_END, 'search-filter');
?>