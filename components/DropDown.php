<?php

/*
 *
 */

namespace app\components;

use yii;
use yii\base\Component;
use kartik\depdrop\DepDrop;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use yii\web\View;
use ReflectionClass;
//use kartik\widgets\Select2;
use kartik\select2\Select2;
use yii\web\JsExpression;
use yii\db\Query;
use yii\helpers\Html;
use app\modules\general\models\TblGeneralMaster;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblProject;
use app\modules\organisation\models\TblProjectState;
use app\modules\geo\models\TblDistricts;
use app\modules\organisation\models\TblPlant;
use app\modules\organisation\models\TblMcc;
use app\modules\geo\models\TblStates;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\organisation\models\TblRegions;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\usermanagement\models\Role;

class DropDown extends Component {

    public function generalMaster($type, $model, $form, $name, $iconClass, $class = 'col-md-6', $disable = false, $attr = '', $value_field = 'master_code', $except = [], $checkParent = false, $parent_master_type = [], $parent_field_value = [], $displayCode = '', $searchable = false, $parentId = '', $is_foreign_key = FALSE, $foreign_key_name = '', $foreign_key_value = '', $is_active = true, $mapped = false, $selected_code = '', $for_rejecting = false) {
        $attr = !empty($attr) ? $attr : $name;
        $select = [$value_field, 'field_value'];
        if (!empty($displayCode)) {
            $select[] = $displayCode;
        }
        if (!empty($parentId)) {
            $select[] = $parentId;
        }
        $list = TblGeneralMaster::find()->select($select)->where(['master_type' => $type])->andWhere(['NOT IN', 'field_value', $except])->orderby('field_value ASC');
        if ($checkParent) {
            $query = TblGeneralMaster::find()->select(['master_code'])->where(['master_type' => $parent_master_type, 'field_value' => $parent_field_value]);
            $list = $list->andWhere(['parent_id' => $query]);
        }
        if ($mapped) {
            $list = $list->leftJoin('tbl_user_item_mapping', 'tbl_user_item_mapping.mapped_item_code = tbl_general_master.item_code');
            $list = $list->andWhere(['or', ['in', 'tbl_user_item_mapping.role_name', Yii::$app->session['__userRoles']], ['tbl_general_master.master_code' => $selected_code]]);
        }
        if ($is_active) {
            $list = $list->andWhere(['is_active' => 1]);
        }
        if ($for_rejecting) {
            $list = $list->andWhere(['!=', 'field_value', 'Rejected']);
        }
        $list = $list->all();
        $list = ArrayHelper::map($list, $value_field, function ($list) use ($displayCode, $foreign_key_name, $is_foreign_key, $foreign_key_value) {
                    $val = Yii::t('app', $list->field_value);
                    $val .= !empty($displayCode) ? '(' . $list->$displayCode . ')' : '';
                    $val .= $is_foreign_key ? '(' . Yii::$app->general->getforeignkey($list->$foreign_key_name, $foreign_key_value) . ')' : '';
                    return $val;
                });
        if ($searchable) {
            echo $form->field($model, $name, ['options' => ['class' => $class],
                'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
            ])->widget(Select2::classname(), [
                'data' => $list,
                'options' => ['class' => $class],
                'pluginOptions' => [
                    'placeholder' => Yii::t('app', 'Select ' . $model->getAttributeLabel($attr)),
                    'allowClear' => true
                ],
            ])->label(Yii::t('app', $model->getAttributeLabel($attr)));
        } else {
            return $form->field($model, $name, ['options' => ['class' => $class],
                        'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
                    ])->dropDownList($list, ['prompt' => 'Select ' . $model->getAttributeLabel($attr), 'disabled' => $disable]);
        }
    }

    public function orgDropdown($model, $form, $name = 'organisation_type', $prompt = 'Select', $iconClass = 'gi gi-building fa-1halfx text-muted', $class = 'col-md-6', $islable = false, $disable = false, $master_type = '', $field_value = '', $searchable = false, $branch = [], $parent_code = [], $rlsFlag = true) {
        $org = new TblOrganisationMaster();
        $org_data = $org->getOrganizations($master_type, $field_value, $parent_code, $branch, $rlsFlag);
        if ($searchable) {
            echo $form->field($model, $name, ['options' => ['class' => $class],
                'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
            ])->widget(Select2::classname(), [
                'data' => $org_data,
                'options' => ['class' => $class],
                'pluginOptions' => [
                    'placeholder' => Yii::t('app', $prompt),
                    'allowClear' => true
                ],
            ])->label(Yii::t('app', $islable));
        } else {
            echo $form->field($model, $name, ['options' => ['class' => $class],
                        'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'])
                    ->dropDownList($org_data, ['prompt' => Yii::t('app', $prompt), 'disabled' => $disable])->label(Yii::t('app', $islable));
        }
    }

    //this is dropdown of user which is dependent on project
//    public function projectUser($model, $form, $depends, $name = 'user_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '') {
//        $this->dependedDropdown($model, $form, $depends, $name, $islable, '/usermanagement/user/project-user-list', 'Select User', $multiple, $model->$name, $class, $iconClass);
//    }

    public function OrganizationUser($model, $form, $name = 'user_code', $prompt = 'Select', $iconClass = 'gi gi-building fa-1halfx text-muted', $class = 'form-group col-md-3', $islable = false, $disable = false, $gridView = false, $multiple = false, $received_org_master_code = '', $get_party_user = false, $is_active = false) {
        $org_user = new User();
        if ($get_party_user) {
            $tbl_org_model = new TblUserOrganizationMapping();
            $tbl_org_model->organization_code = $received_org_master_code;
            $tbl_org_model->organization_type = 'PARTY';
            $org_user_data = $tbl_org_model->getPartyUsers($is_active);
        } else {
            $org_user_data = $org_user->getOrganizationUser();
        }
        //this code is for searchable dropdown
        if ($gridView) {
            return $form->field($model, $name, ['options' => ['class' => $class],
                        'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
                    ])->widget(Select2::classname(), [
                        'data' => $org_user_data,
                        'options' => ['class' => $class],
                        'pluginOptions' => [
                            'placeholder' => Yii::t('app', $prompt),
                            'allowClear' => true
                        ],
                    ])->label(Yii::t('app', $islable));
        } else {
            echo $form->field($model, $name, ['options' => ['class' => $class],
                'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
            ])->widget(Select2::classname(), [
                'data' => $org_user_data,
                'options' => ['class' => $class, 'multiple' => $multiple],
                'pluginOptions' => [
                    'placeholder' => Yii::t('app', $prompt),
                    'allowClear' => true
                ],
            ])->label(Yii::t('app', $islable));
        }
        // this code is for dropdown is not searchable
//        echo $form->field($model, $name, ['options' => ['class' => $class],
//                    'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'])
//                ->dropDownList($org_user_data, ['prompt' => Yii::t('app', $prompt), 'disabled' => $disable])->label(Yii::t('app', $islable));
    }

    public function travelDetail($model, $form, $depends, $name = 'travel_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '') {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/travel/tbl-travel/travel-list', 'Select Job', $multiple, $model->$name, $class, $iconClass);
    }

    public function orgUser($model, $form, $depends, $name = 'user_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select User', $searchable = false) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/usermanagement/user/org-user', $prompt, $multiple, $model->$name, $class, $iconClass, $searchable, $model->$name);
    }

    public function orgMaster($model, $form, $depends, $name = 'user_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Party', $searchable = false) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/employee/tbl-employee-master/org-master-user', $prompt, $multiple, $model->$name, $class, $iconClass, $searchable, $model->$name);
    }

    public function orgEmployee($model, $form, $depends, $name = 'employee_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Employee', $searchable = false) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/usermanagement/user/org-employee', $prompt, $multiple, $model->$name, $class, $iconClass, $searchable, $model->$name);
    }

    public function productSerialNo($model, $form, $depends, $name = 'sr_no', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Sr. No.', $value = '', $searchable = FALSE) {
        $value = !empty($value) ? strtoupper($value) : $value;
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/inventory/tbl-dispatch/get-serial-no', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function productNewSerialNo($model, $form, $depends, $name = 'sr_no', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Sr. No.', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/inventory/tbl-material-stock/get-serial-no', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function machineSpare($model, $form, $depends, $name = 'product_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Machine', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/general/tbl-general-master/get-machine-spare-list', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function branch($model, $form, $depends, $name = 'org_master_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Branch', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/organisation/tbl-organisation-master/get-branch', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function partyList($model, $form, $depends, $name = 'org_master_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select User', $searchable = false) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/organisation/tbl-organisation-master/party-list', $prompt, $multiple, $model->$name, $class, $iconClass, $searchable);
    }

    public function machineSrNo($model, $form, $depends, $name = 'machine_sr_no', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Machine Sr No', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/complaint/tbl-complaint-detail/product-srno-list', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function complaintSubType($model, $form, $depends, $name = 'complaint_sub_type', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Sub Type', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/general/tbl-general-master/get-sub-type-list', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function complaintSubTypeFreeAccess($model, $form, $depends, $name = 'complaint_sub_type', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Sub Type', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/complaint/tbl-complaint-log/get-sub-type-list', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function generalParentKey($model, $form, $depends, $name = 'parent_id', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Parent', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/general/tbl-general-master/get-parent-id', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function pendingSerialNo($model, $form, $depends, $name = 'sr_no', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Sr. No.', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/inventory/tbl-dispatch/get-instal-pending-serial-no', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function machineList($model, $form, $depends, $name = 'machine_type', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Machine ', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/inventory/tbl-dispatch/machine-list', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function userMappedOrg($model, $form, $depends, $name = 'to_org_master_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select To Party', $searchable = false) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/usermanagement/user/user-mapped-org', $prompt, $multiple, $model->$name, $class, $iconClass, $searchable, $model->$name);
    }

    public function userSpare($model, $form, $depends, $name = 'product_code', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Spare', $searchable = false) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/inventory/tbl-material-stock/user-spares', $prompt, $multiple, $model->$name, $class, $iconClass, $searchable, $model->$name);
    }

    public function spareSerialNo($model, $form, $depends, $name = 'sr_no', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Spare Serial No.', $searchable = false) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/inventory/tbl-material-stock/spare-serialno', $prompt, $multiple, $model->$name, $class, $iconClass, $searchable, $model->$name);
    }

    public function depend_dropdown($flag, $model, $form, $depends, $class = 'form-group col-md-3', $label = false, $name = '', $initDepends = '', $disable = false, $iconClass = 'gi gi-globe_af fa-1halfx text-muted', $placeHolder = '', $multiple = false) {
        $depends = explode(',', $depends);
        $data = $this->getLabels($flag);
        $dropDownType = DepDrop::TYPE_DEFAULT;
        if (isset($data['searchable']) && $data['searchable']) {
            $dropDownType = DepDrop::TYPE_SELECT2;
        }
        $data['model_key'] = !empty($data['model_key']) ? $data['model_key'] : '';
        $data['ref_code'] = !empty($data['ref_code']) ? $data['ref_code'] : '';
        $data['depend_key'] = !empty($data['depend_key']) ? $data['depend_key'] : '';
        $fields = explode(',', $data['fields']);
        $control_name = ($name == '') ? $data['name'] : $name;
        $field_value = isset($model->{$control_name}) ? $model->{$control_name} : '';
        $text_value = isset($model->{$fields[1]}) ? $model->{$fields[1]} : '';
        $display_code = isset($data['display_code']) ? $data['display_code'] : FALSE;
        $inner_join_table = isset($data['inner_join_table']) ? $data['inner_join_table'] : '';
        $inner_join_with_table = isset($data['inner_join_with_table']) ? $data['inner_join_with_table'] : '';
        $inner_join_key = isset($data['inner_join_key']) ? $data['inner_join_key'] : '';
        $inner_join_with_key = isset($data['inner_join_with_key']) ? $data['inner_join_with_key'] : '';
        $inner_join_compare_key = isset($data['inner_join_compare_key']) ? $data['inner_join_compare_key'] : '';
        echo $form->field(
                        $model, $control_name, ['options' => ['class' => $class], 'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'])
                ->widget(DepDrop::classname(), [
                    'type' => $dropDownType,
                    'data' => [$model->{$control_name} => $model->{$control_name}],
                    'name' => $control_name,
                    'options' => ['disabled' => $disable, 'multiple' => $multiple],
                    'pluginOptions' => [
                        'depends' => $depends,
//                        'initDepends' => [$initDepends],
                        'placeholder' => !empty($placeHolder) ? $placeHolder : Yii::t('app', $data['prompt']),
                        'url' => Url::to(['/site/get-data']),
                        'allParam' => [$data['model'], $data['model_key'], $data['dependModel'], $data['depend'], $data['depend_key'], $data['ref_code'], $data['fields'], $field_value, $display_code, $inner_join_table, $inner_join_with_table, $inner_join_key, $inner_join_with_key, $inner_join_compare_key],
                        'initialize' => true
                    ]
                ])->label(Yii::t('app', $label));
        if (isset($data['searchable']) && $data['searchable']) {
            $script = "$(document).ready(function() {
            let isTriggered = false;  
            var modelname = '" . strtolower((new ReflectionClass($model))->getShortName()) . "';
            var fieldName = '" . strtolower($control_name) . "';
            $('#'+modelname+'-'+fieldName).on('change', function() {
                if (!isTriggered) {
                    isTriggered = true; 
                    $(this).trigger('select2:select');
                    setTimeout(() => {
                        isTriggered = false;
                    }, 0);  
                }
            });
        });";
            Yii::$app->view->registerJs($script, View::POS_END, 'depend-dropdown-js' . $control_name);
        }
    }

    private function dependedDropdown($model, $form, $depends, $name, $islable = false, $url = '', $placeholder = '', $multiple, $extraParam = '', $class, $iconClass = '', $searchable = false, $value = '') {
        $depends = explode(',', $depends);
        $array = [];
        if ($searchable) {
            $array['type'] = DepDrop::TYPE_SELECT2;
        }
        $final_array = [];
        if ($model->hasAttribute($name)) {
            if (is_array($model->{$name})) {
                $final_array = array_combine($model->{$name}, $model->{$name});
            } else {
                $final_array = [$model->{$name} => $model->{$name}];
            }
        } else {
            $final_array = [$value => $value];
        }
        $array['data'] = $final_array;
        $array['name'] = $name;
        $array['options'] = ['multiple' => $multiple];
        $array['pluginOptions'] = [
            'depends' => $depends,
            'placeholder' => Yii::t('app', $placeholder),
            'url' => Url::to([$url]),
            'allParam' => ["'" . $extraParam . "'"],
            'initialize' => true,
            'allowClear' => true,
        ];
        if ($multiple)
            $placeholder = FALSE;

        $template = !empty($iconClass) ? '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}' : '{input}{error}{hint}';
        $data = $form->field($model, $name, ['options' => ['class' => $class], 'template' => $template])
                        ->widget(DepDrop::classname(), $array)->label(Yii::t('app', $islable));

        if ($searchable) {
            $script = "$(document).ready(function() {
            let isTriggered = false;  
            var modelname = '" . strtolower((new ReflectionClass($model))->getShortName()) . "';
            var fieldName = '" . strtolower($name) . "';
            $('#'+modelname+'-'+fieldName).on('change', function() {
                if (!isTriggered) {
                    isTriggered = true; 
                    $(this).trigger('select2:select');
                    setTimeout(() => {
                        isTriggered = false;
                    }, 0);  
                }
            });
        });";
            Yii::$app->view->registerJs($script, View::POS_END, 'depdrop-js' . $name);
        }
        return $data;
    }

    public function dropdown($flag, $model, $form, $iconClass = 'fa fa-group fa-1halfx text-muted', $class = 'col-md-3', $label = false, $disable = false, $name = '', $searchable = false, $propt = '') {
        $data = $this->getLabels($flag);
        $control_name = ($name == '') ? $data['name'] : $name;
        $records = $this->withoutLocal($data, $model);

        if ($searchable) {
            echo $form->field($model, $control_name, ['options' => ['class' => $class],
                'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
            ])->widget(Select2::classname(), [
                'data' => $records,
                'options' => ['class' => $class],
                'pluginOptions' => [
                    'placeholder' => !empty($propt) ? $propt : Yii::t('app', $data['prompt']),
                    'allowClear' => true
                ],
            ]);

            $script = "$(document).ready(function() {
            let isTriggered = false;  
            var modelname = '" . strtolower((new ReflectionClass($model))->getShortName()) . "';
            var fieldName = '" . strtolower($control_name) . "';
            $('#'+modelname+'-'+fieldName).on('change', function() {
                if (!isTriggered) {
                    isTriggered = true; 
                    $(this).trigger('select2:select');
                    setTimeout(() => {
                        isTriggered = false;
                    }, 0);  
                }
            });
        });";
            Yii::$app->view->registerJs($script, View::POS_END, 'dropdown-js' . $control_name);
        } else {
            echo $form->field($model, $control_name, ['options' => ['class' => $class],
                'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
            ])->dropDownList($records, ['prompt' => $data['prompt'], 'disabled' => $disable]);
        }


//echo $form->field($model, $control_name, ['options' => ['class' => $class]])->dropDownList($records, ['prompt' => Yii::t('app', $data['prompt']), 'disabled' => $disable])->label(Yii::t('app', $label));
    }

    public function withoutLocal($labelData, $old_model) {
        $fields = explode(',', $labelData['fields']);
        $model_name = Yii::$app->path->define($labelData['model']);
        $model = new $model_name();
        $where = [];
        $like = [];
        if ($model->hasAttribute('is_active')) {
            $where['is_active'] = 1;
        }
        if (isset($labelData['whereCondition'])) {
            $where = array_merge($labelData['whereCondition'], $where);
        }
        if (isset($labelData['likeCondition'])) {
            $like = array_merge($like, $labelData['likeCondition']);
            $like[] = false;
        }

        if ($model->hasAttribute('org_master_code')) {
            $where['org_master_code'] = Yii::$app->general->getUserParentChildOrg();
        }
        $select_fields[] = $fields[0];
        $select_fields[] = $fields[1];
        if (!empty($fields[2])) {
            array_push($select_fields, $fields[2]);
        }
        if (isset($old_model->{$fields[0]}) && $old_model->{$fields[0]} != '') {
            $unionQuery = $model->find()
                            ->select($select_fields)
                            ->where([$fields[0] => $old_model->{$fields[0]}])
                            ->createCommand()->rawSql;
            $records = $model->find()->select($select_fields)->where($where)
                            ->union($unionQuery)->all();
        } elseif (isset($labelData['likeCondition'])) {
            $records = $model->find()->select($select_fields)->where($where)->andFilterWhere($like)->all();
        } else {
            $records = $model->find()->select($select_fields)->where($where)->all();
        }
        $records = ArrayHelper::map($records, $fields[0], function($model) use($fields) {
                    $val = $fields[1] == 'table_name' ? ucwords(str_replace('_', ' ', str_replace('tbl_', '', $model[$fields[1]]))) : $model[$fields[1]];
                    if (!empty($fields[2])) {
                        $val .= ' (' . $model[$fields[2]] . ')';
                    }
                    return $val;
                });
        asort($records, SORT_NATURAL | SORT_FLAG_CASE);
        return $records;
    }

    public function getLabels($l) {
        $label = [
            'company' => ['name' => 'org_master_code', 'fields' => 'org_master_code,organisation_name', 'prompt' => Yii::t('app', 'Select Company'), 'model' => 'TblOrganisationMaster', 'model_key' => 'org_master_code', 'depend' => 'project_code', 'dependModel' => 'TblProject', 'depend_key' => 'org_master_code', 'ref_code' => 'project_code', 'searchable' => true],
            'project_code' => ['name' => 'project_code', 'fields' => 'project_code,project_code', 'prompt' => Yii::t('app', 'Select Project'), 'model' => 'Tblproject', 'depend' => 'location_code'],
            'party' => ['name' => 'party_code', 'fields' => 'org_master_code,organisation_name', 'prompt' => Yii::t('app', 'Select Party'), 'model' => 'TblOrganisationMaster', 'model_key' => 'parent_code_1', 'depend' => 'company_code', 'dependModel' => 'TblOrganisationMaster', 'depend_key' => 'org_master_code', 'ref_code' => 'org_master_code', 'searchable' => true],
            'plant' => ['name' => 'plant_code', 'fields' => 'org_master_code,organisation_name', 'prompt' => Yii::t('app', 'Select Plant'), 'model' => 'TblOrganisationMaster', 'model_key' => 'parent_code_1', 'depend' => 'party_code', 'dependModel' => 'TblOrganisationMaster', 'depend_key' => 'org_master_code', 'ref_code' => 'org_master_code', 'searchable' => true],
            'mcc' => ['name' => 'mcc_code', 'fields' => 'org_master_code,organisation_name', 'prompt' => Yii::t('app', 'Select MCC'), 'model' => 'TblOrganisationMaster', 'model_key' => 'parent_code_1', 'depend' => 'plant_code', 'dependModel' => 'TblOrganisationMaster', 'depend_key' => 'org_master_code', 'ref_code' => 'org_master_code', 'searchable' => true],
            'district' => ['name' => 'district_code', 'fields' => 'district_code,district_name', 'prompt' => Yii::t('app', 'Select District'), 'model' => 'TblDistricts', 'model_key' => 'state_code', 'depend' => 'state_code', 'dependModel' => 'TblStates'],
            'sub_district' => ['name' => 'sub_district_code', 'fields' => 'sub_district_code,sub_district_name', 'prompt' => Yii::t('app', 'Select Sub District'), 'model' => 'TblSubDistricts', 'model_key' => 'district_code', 'depend' => 'district_code', 'dependModel' => 'TblDistricts'],
            'village' => ['name' => 'village_code', 'fields' => 'village_code,village_name', 'prompt' => Yii::t('app', 'Select Village'), 'model' => 'TblVillages', 'model_key' => 'sub_district_code', 'depend' => 'sub_district_code', 'dependModel' => 'TblSubDistricts'],
            'location' => ['name' => 'location_code', 'fields' => 'location_code,location_name', 'prompt' => Yii::t('app', 'Select Location'), 'model' => 'TblLocations', 'model_key' => 'location_code', 'depend' => 'project_code', 'dependModel' => 'TblProjectLocations', 'depend_key' => 'location_code', 'ref_code' => 'project_code', 'searchable' => true],
            'permission_group' => ['name' => 'code', 'fields' => 'code,name', 'prompt' => Yii::t('app', 'Select Group'), 'model' => 'AuthItemGroup'],
            'region' => ['name' => 'region_code', 'fields' => 'region_code,region_name', 'prompt' => Yii::t('app', 'Select Region'), 'model' => 'TblRegions'],
            'project' => ['name' => 'project_code', 'fields' => 'project_code,project_name', 'prompt' => Yii::t('app', 'Select Project'), 'model' => 'TblProject'],
            'states' => ['name' => 'state_code', 'fields' => 'state_code,state_name', 'prompt' => Yii::t('app', 'Select States'), 'model' => 'TblStates'],
            'user' => ['name' => 'id', 'fields' => 'id,name', 'prompt' => Yii::t('app', 'Select User'), 'model' => 'User'],
            'general' => ['name' => 'master_code', 'fields' => 'master_code,field_value', 'prompt' => Yii::t('app', 'Select Sub Type'), 'model' => 'TblGeneralMaster', 'model_key' => 'parent_id', 'depend' => 'parent_id', 'dependModel' => 'TblGeneralMaster', 'searchable' => false],
            'general_product' => ['name' => 'product_code', 'fields' => 'master_code,field_value', 'prompt' => Yii::t('app', 'Select Machine'), 'model' => 'TblGeneralMaster', 'model_key' => 'master_type', 'depend' => 'product_type', 'dependModel' => 'TblGeneralMaster'],
            'branch_region' => ['name' => 'region_code', 'fields' => 'region_code,region_name', 'prompt' => Yii::t('app', 'Select Region'), 'model' => 'TblRegions', 'model_key' => 'org_master_code', 'depend' => 'nearest_branch', 'dependModel' => 'TblRegions'],
            'party_location' => ['name' => 'location_code', 'fields' => 'location_code,location_name', 'prompt' => Yii::t('app', 'Select Location'), 'model' => 'TblLocations', 'model_key' => 'region_code', 'depend' => 'org_master_code', 'dependModel' => 'TblRegions', 'depend_key' => 'region_code', 'ref_code' => 'org_master_code', 'searchable' => TRUE],
            'org_type_user' => ['name' => 'user_code', 'fields' => 'id,name', 'prompt' => Yii::t('app', 'Select User'), 'model' => 'User', 'model_key' => 'id', 'depend' => 'org_master_type', 'dependModel' => 'User', 'depend_key' => 'org_master_type', 'ref_code' => 'org_master_code'],
            'org_project' => ['name' => 'project_code', 'fields' => 'project_code,project_name', 'prompt' => Yii::t('app', 'Select Project'), 'model' => 'TblProject', 'model_key' => 'org_master_code', 'depend' => 'org_master_code', 'dependModel' => 'TblProject', 'depend_key' => 'org_master_code', 'ref_code' => 'org_master_code'],
            'expense_user' => ['name' => 'user_code', 'fields' => 'user_code,name', 'prompt' => Yii::t('app', 'Select User'), 'model' => 'User', 'model_key' => 'refference_code', 'depend' => 'org_master_code', 'dependModel' => 'TblEmployeeMaster', 'depend_key' => 'employee_code', 'ref_code' => 'org_master_code', 'inner_join_table' => 'tbl_expense_master', 'inner_join_with_table' => 'main_table', 'inner_join_key' => 'user_code', 'inner_join_with_key' => 'user_code', 'inner_join_compare_key' => 'from_date::date#to_date::date', 'searchable' => true],
            'master_type' => ['name' => 'master_type', 'fields' => 'master_type,master_type', 'prompt' => Yii::t('app', 'Select Type'), 'model' => 'TblGeneralMaster'],
            'trip_detail_org' => ['name' => 'org_master_code', 'fields' => 'org_master_code,organisation_name', 'prompt' => Yii::t('app', 'Select Organization'), 'model' => 'TblOrganisationMaster', 'model_key' => 'org_master_code', 'depend' => 'trip_code', 'dependModel' => 'TblTripDetail', 'depend_key' => 'org_master_code', 'ref_code' => 'trip_code'],
            'table_name' => ['name' => 'table_name', 'fields' => 'table_name,table_name', 'prompt' => Yii::t('app', 'Select Table Name'), 'model' => 'TblLateRecords'],
            'app_type' => ['name' => 'app_type', 'fields' => 'operator_type,api_name', 'prompt' => 'Select Type', 'model' => 'TblApiMaster', 'whereCondition' => ['receiver_type' => 'APP_NOTIFICATION']],
            'spare_code' => ['name' => 'product_code', 'fields' => 'item_code,field_value,item_code', 'prompt' => 'Select Spare', 'model' => 'TblGeneralMaster', 'whereCondition' => ['master_type' => 'spare_type']],
            'role' => ['name' => 'role', 'fields' => 'name,description', 'prompt' => Yii::t('app', 'Select Role'), 'model' => 'Role', 'whereCondition' => ['type' => '1']],
            'master_types' => ['name' => 'master_type', 'fields' => 'master_code,field_value', 'prompt' => 'Select Machine', 'model' => 'TblGeneralMaster', 'whereCondition' => ['master_type' => 'machine_type']],
        ];
        return $label[$l];
    }

    public function getRecords($l) {
        $records = [
            'misc_detail' => [
                'name' => 'misc_detail',
                'prompt' => Yii::t('app', 'Select Misc'),
                'data' => ['0' => Yii::t('app', 'No'), '1' => Yii::t('app', 'Yes'), '2' => 'Poor'],
            ],
            'day_type' => [
                'name' => 'day_type',
//                'prompt' => Yii::t('app', 'Select'),
                'data' => ['0' => Yii::t('app', 'Half'), '1' => Yii::t('app', 'Full')],
            ],
            'material_type' => [
                'name' => 'material_type',
                'prompt' => Yii::t('app', 'Type'),
                'data' => ['0' => Yii::t('app', 'Import'), '1' => Yii::t('app', 'Manual')],
            ],
            'type' => [
                'name' => 'type',
                'prompt' => Yii::t('app', 'Type'),
                'data' => ['0' => Yii::t('app', 'Fresh'), '1' => Yii::t('app', 'Faulty')],
            ],
            'product_type' => [
                'name' => 'product_type',
                'prompt' => Yii::t('app', 'Machine Type'),
                'data' => ['machine_type' => Yii::t('app', 'Machine'), 'spare_type' => Yii::t('app', 'Spare')],
            ],
            'exp_type' => [
                'name' => 'exp_type',
                'prompt' => Yii::t('app', 'Select Type'),
                'data' => [1 => Yii::t('app', 'User'), 2 => Yii::t('app', 'Branch')],
            ],
            'user_filter' => [
                'name' => 'user_filter',
                'prompt' => Yii::t('app', 'Select Type'),
                'data' => [1 => Yii::t('app', 'Branch Wise'), 0 => Yii::t('app', 'Party Wise')],
            ],
            'installation_type' => [
                'name' => 'installation_type',
                'prompt' => Yii::t('app', 'Select Type'),
                'data' => [2 => Yii::t('app', 'Re-installation'), 0 => Yii::t('app', 'Installation')],
            ],
            'stock_type' => [
                'name' => 'stock_type',
                'prompt' => Yii::t('app', 'Select Report Type'),
                'data' => [0 => Yii::t('app', 'Product Wise'), 1 => Yii::t('app', 'SR.NO. Wise')],
            ],
            'machine_type' => [
                'name' => 'machine_type',
                'prompt' => Yii::t('app', 'Product Type'),
                'data' => [0 => Yii::t('app', 'All'), 1 => Yii::t('app', 'New'), 2 => Yii::t('app', 'Faulty'), 3 => Yii::t('app', 'Repaired')],
            ],
            'update_status' => [
                'name' => 'update_status',
                'prompt' => Yii::t('app', 'Status'),
                'data' => [0 => Yii::t('app', 'N/A'), 1 => Yii::t('app', 'UPDATE'), 2 => Yii::t('app', 'UPDATE & EMAIL')],
            ],
            'boolean_value' => [
                'name' => 'boolean_value',
                'prompt' => Yii::t('app', 'Select'),
                'data' => ['0' => Yii::t('app', 'No'), '1' => Yii::t('app', 'Yes')],
            ],
            'data_status' => [
                'name' => 'data_status',
                'prompt' => Yii::t('app', 'Select'),
                'data' => [0 => Yii::t('app', 'Pending'), 1 => Yii::t('app', 'Sent'), 2 => Yii::t('app', 'Success'), 3 => Yii::t('app', 'Error')],
            ],
            'expense_type' => [
                'name' => 'expense_type',
                'prompt' => Yii::t('app', 'Select Expence Type'),
                'data' => ['COMPLAIN' => Yii::t('app', 'Complain'), 'INSTALLATION' => Yii::t('app', 'Installation'), 'PMS' => Yii::t('app', 'PMS'), 'TRIP' => Yii::t('app', 'Trip'), 'OTHER' => Yii::t('app', 'Other')],
            ],
            'level_type' => [
                'name' => 'level_type',
                'prompt' => Yii::t('app', 'Select Level'),
                'data' => ['1' => Yii::t('app', 'Level 1'), '2' => Yii::t('app', 'Level 2'), '3' => Yii::t('app', 'Level 3'), '4' => Yii::t('app', 'Level 4')],
            ],
            'payment_mode' => [
                'name' => 'payment_mode',
                'prompt' => Yii::t('app', 'Select Payment Mode'),
                'data' => ['Cash' => Yii::t('app', 'Cash'), 'Credit' => Yii::t('app', 'Credit')],
            ],
            'complaint_log_status' => [
                'name' => 'complaint_log_status',
                'prompt' => Yii::t('app', 'Select Complaint Status'),
                'data' => ['0' => Yii::t('app', 'Call requested'), '1' => Yii::t('app', 'Call Placed'), '2' => Yii::t('app', 'Complain Generated'), '3' => Yii::t('app', 'Complain Rejected')],
            ],
            'active_status' => [
                'name' => 'is_active',
                'prompt' => Yii::t('app', 'Select Status'),
                'data' => [0 => Yii::t('app', 'In Active'), 1 => Yii::t('app', 'Active')],
            ],
            'final_status' => [
                'name' => 'final_status',
                'prompt' => Yii::t('app', 'Select Close Status'),
                'data' => [0 => Yii::t('app', 'Pending'), 1 => Yii::t('app', 'Closed'), 2 => Yii::t('app', 'Reopen')],
            ],
        ];
        return $records[$l];
    }

    public function dropdownStatic($flag, $model, $form, $class = 'form-group padding-right-5 col-sm-2', $label = false, $disable = false, $name = '', $addAll = false, $iconClass = 'fa fa-cog fa-1halfx text-muted', $gridView = false) {
        $data = $this->getRecords($flag);
        $control_name = ($name == '') ? $data['name'] : $name;
        $records = $data['data'];

        if (!in_array($flag, array('p_type'))) {
            asort($records, SORT_NATURAL | SORT_FLAG_CASE);
        }
        if ($addAll) {
            $records = [0 => Yii::t('app', 'All')] + $records;
        }
//        echo $form->field($model, $name, ['options' => ['class' => $class],
//                    'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'])
//                ->dropDownList($org_data, ['prompt' => Yii::t('app', $prompt), 'disabled' => $disable])->label(Yii::t('app', $islable));
        if ($gridView) {
            return $form->field($model, $control_name, ['options' => ['class' => $class],
                        'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'])->dropDownList($records, ['prompt' => Yii::t('app', $data['prompt']), 'disabled' => $disable])->label(Yii::t('app', $label));
        }
        echo $form->field($model, $control_name, ['options' => ['class' => $class],
            'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'])->dropDownList($records, ['prompt' => Yii::t('app', $data['prompt']), 'disabled' => $disable])->label(Yii::t('app', $label));
    }

    public function dependedDropdownMultiple($flag, $model, $form, $depends, $name, $class, $iconClass, $id = '', $islable = false, $place_holder = false, $placeholder = '', $url = '/site/get-data', $multiple = true, $extraParam = '') {
        $id = strtolower((new ReflectionClass($model))->getShortName() . '-' . $name);
        $depends = explode(',', $depends);
//        $iconClass = '';
        $data = $this->getLabels($flag);
        $dropDownType = DepDrop::TYPE_DEFAULT;
        if (isset($data['searchable']) && $data['searchable']) {
            $dropDownType = DepDrop::TYPE_SELECT2;
        }
        $data['model_key'] = !empty($data['model_key']) ? $data['model_key'] : '';
        $data['ref_code'] = !empty($data['ref_code']) ? $data['ref_code'] : '';
        $data['depend_key'] = !empty($data['depend_key']) ? $data['depend_key'] : '';
        $fields = explode(',', $data['fields']);
        $control_name = ($name == '') ? $data['name'] : $name;
        $field_value = isset($model->{$control_name}) ? $model->{$control_name} : '';
        $text_value = isset($model->{$fields[1]}) ? $model->{$fields[1]} : '';
        $display_code = isset($data['display_code']) ? $data['display_code'] : FALSE;

        if ($multiple)
            $placeholder = FALSE;
        echo $form->field(
//                $model, $control_name, ['options' => ['class' => $class], 'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'])
                $model, $control_name, ['options' => ['class' => $class], 'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{label}{input}{error}{hint}'])->widget(DepDropComp::classname(), [
            'type' => DepDropComp::TYPE_MULTISELECT,
            'options' => [
                'multiple' => true,
                'class' => 'multiselectDropDown',
            ],
            'model' => $model,
            'attribute' => $control_name,
            'data' => !empty($model->{$control_name}) ? $model->{$control_name} : [''],
            'value' => !empty($model->{$control_name}) ? $model->{$control_name} : [0],
            'multiSelectOptions' => [
                'id' => $id,
                'clientOptions' =>
                    [
                    'includeSelectAllOption' => true,
                    'numberDisplayed' => 0,
                    'disableIfEmpty' => false,
                    'buttonClass' => 'form-control text-left',
                    'buttonContainer' => '<div class="form-group"/>',
                    'buttonWidth' => '100%'
                ],
            ],
            'pluginOptions' => [
                'depends' => $depends,
                'placeholder' => $place_holder,
                'url' => Url::to([$url]),
                'allParam' => [$data['model'], $data['model_key'], $data['dependModel'], $data['depend'], $data['depend_key'], $data['ref_code'], $data['fields'], $field_value, $display_code],
                'initialize' => true,
            ]
        ])->label(Yii::t('app', $islable));
    }

    private function dependedDropdownGridView($model, $form, $depends, $name, $islable = false, $url = '', $placeholder = '', $multiple, $extraParam = '', $class, $iconClass = '', $searchable = false, $value = '') {
        $depends = explode(',', $depends);
        $array = [];
        if ($searchable) {
            $array['type'] = DepDrop::TYPE_SELECT2;
        }
        if ($model->hasAttribute($name)) {
            $array['data'] = [$model->{$name} => $model->{$name}];
        } else {
            $array['data'] = [$value => $value];
        }
        $array['name'] = $name;
        $array['options'] = ['multiple' => $multiple];
        $array['pluginOptions'] = [
            'depends' => $depends,
            'placeholder' => Yii::t('app', $placeholder),
            'url' => Url::to([$url]),
            'allParam' => ["'" . $extraParam . "'"],
            'initialize' => true,
            'allowClear' => true,
        ];
        if ($multiple)
            $placeholder = FALSE;
        return $form->field(
                                $model, $name, ['options' => ['class' => $class], 'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'])
                        ->widget(DepDrop::classname(), $array)->label(Yii::t('app', $islable));
    }

    public function OrganizationUserWithoutRls($model, $form, $name = 'user_code', $prompt = 'Select', $iconClass = 'gi gi-building fa-1halfx text-muted', $class = 'form-group col-md-3', $islable = false, $disable = false, $gridView = false, $multiple = false) {
        $org_user = new User();
        $org_user_data = $org_user->getOrganizationUser('', false, '', false);
//this code is for searchable dropdown
        if ($gridView) {
            return $form->field($model, $name, ['options' => ['class' => $class],
                        'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
                    ])->widget(Select2::classname(), [
                        'data' => $org_user_data,
                        'options' => ['class' => $class],
                        'pluginOptions' => [
                            'placeholder' => Yii::t('app', $prompt),
                            'allowClear' => true
                        ],
                    ])->label(Yii::t('app', $islable));
        } else {
            echo $form->field($model, $name, ['options' => ['class' => $class],
                'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
            ])->widget(Select2::classname(), [
                'data' => $org_user_data,
                'options' => ['class' => $class, 'multiple' => $multiple],
                'pluginOptions' => [
                    'placeholder' => Yii::t('app', $prompt),
                    'allowClear' => true
                ],
            ])->label(Yii::t('app', $islable));
        }
    }

    public function productNewGrepNo($model, $form, $depends, $name = 'sr_no', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/complaint/tbl-complaint/get-grep-no-list', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function getParentProduct($model, $form, $depends, $name = 'sr_no', $islable = false, $multiple = false, $class = 'form-group col-sm-3', $iconClass = '', $prompt = 'Select Sr. No.', $value = '', $searchable = FALSE) {
        return $this->dependedDropdown($model, $form, $depends, $name, $islable, '/general/tbl-general-master/get-parent-spare-list', $prompt, $multiple, '', $class, $iconClass, $searchable, $value);
    }

    public function getBranchMaster($model, $form, $control_name = 'branch_master_code', $iconClass = 'fa fa-group fa-1halfx text-muted', $prompt = 'Select Branch', $class = 'col-md-3', $label = false, $disable = false, $name = '', $searchable = false) {

        $sp_name = 'sp_app_erpsupport_v1_branch_master';
        $param = [];
        $param[] = Yii::$app->session->get('UserCode');
        $output = \Yii::$app->general->getSpData($sp_name, $param);
        if (!empty($output)) {
            $records = ArrayHelper::map($output, 'branch_code', function ($output) {
                        return $output['branch_name'];
                    });
        }
        if ($searchable) {
            echo $form->field($model, $control_name, ['options' => ['class' => $class],
                'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
            ])->widget(Select2::classname(), [
                'data' => $records,
                'options' => ['class' => $class],
                'pluginOptions' => [
                    'placeholder' => Yii::t('app', $prompt),
                    'allowClear' => true
                ],
            ]);
        } else {
            echo $form->field($model, $control_name, ['options' => ['class' => $class],
                'template' => '<div class="detail-icon"><i class="' . $iconClass . '"></i></div>{input}{error}{hint}'
            ])->dropDownList($records, ['prompt' => $prompt, 'disabled' => $disable]);
        }
    }

}
