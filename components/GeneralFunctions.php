<?php

namespace app\components;

use yii;
use yii\base\Component;
use app\modules\general\models\TblGeneralMaster;
use app\modules\sms\models\TblAlertNotification;
use yii\helpers\Html;
use app\modules\usermanagement\models\TblUserOrganizationMapping;
use app\modules\organisation\models\TblOrganisationMaster;
use app\modules\inventory\models\TblDispatchDetail;
use yii\imagine\Image;
use yii\web\UploadedFile;
use app\modules\complaint\models\TblAttachment;

class GeneralFunctions extends Component {

    public function getUserName($username) {
        $name = explode('#', $username);
        $username = isset($name[1]) ? $name[1] : $name[0];

        return $username;
    }

    public function getDesignation($designation) {
        $model = new TblGeneralMaster();
        return $model->find()->where(['is_active' => 1])->all();
    }

    public function getDepartment($department) {
        return $this->find()->where(['is_active' => 1])->all();
    }

    public function getmultiforeignkey($value, $relations = [], $field) {
        $data = '';
        if (isset($value)) {
            foreach ($relations as $key => $rel) {
                $value = $value->$rel;
                if (!isset($value)) {
                    $data = 'error';
                    break;
                }
            }
        } else {
            $data = 'error';
        }
        return $data == '' ? (!empty($value->$field) ? $value->$field : 'N/A') : 'N/A';
    }

    public function getforeignkey($value, $field) {
        return !empty($value) ? (!empty($value->$field) ? $value->$field : 'N/A') : 'N/A';
    }

    public function getSpData($sp, $param) {
        $str = '';
        $count = count($param);
        for ($i = 1; $i <= $count; $i++) {
            $str .= ':paramName' . $i . ',';
        }
        $str = substr($str, 0, -1);
        $command = \Yii::$app->db->createCommand("{CALL {$sp}({$str})}");
        $i = 1;
        foreach ($param as $key => $value) {
            $command->bindValue(':paramName' . $i, $value);
            $i++;
        }
        return $command->queryAll();
    }

    public function getCodeAutoIncrement($model, $auto_inc = 1) {
        $primaryKey = $model->tableSchema->primaryKey[0];
        $tableName = $model->tableName();
        $val = (new \yii\db\Query)
                ->select("MAX(convert(int,LTRIM(RTRIM(" . $primaryKey . ")))) as " . $primaryKey)
                ->from($tableName)
                ->one();
        $number = (int) $val[$primaryKey] + $auto_inc;

        return $number;
    }

    public function saveAlertNotification($mobile, $message = '', $sms_data = [], $save_data = false) {
        $result = Yii::$app->bsmartsms->sendSmsPOST($mobile, $message);
        if ($save_data) {
            $model = new TblAlertNotification();
            $model->setAttributes($sms_data);
            $datetime = date('Y-m-d H:i:s');
            $model->receiver_detail = $mobile;
            $model->receiver_type = 'SMS';
            $model->message = $message;
            $model->status = 'Y';
            $model->send_status = '2';
            $model->entry_datetime = $datetime;
            $model->pick_datetime = $datetime;
            $model->response_datetime = $datetime;
            $model->response_status = $result;
            $model->save();
        }
    }

    public function getGeneralMasterCode($master_type, $field_value) {
        $model = new TblGeneralMaster();
        $model->master_type = $master_type;
        $model->field_value = $field_value;
        $data = $model->getMasterCode();
        $master_code = '';
        if (!empty($data)) {
            $master_code = $data->master_code;
        }
        return $master_code;
    }

    public function getUniqueKey($auto_inc = 0) {
        $key = date('YmdHis');
        $key = $key + $auto_inc;
        $key .= !empty(gettimeofday()['usec']) ? substr(gettimeofday()['usec'], 0, 2) : 00;
        return str_pad(Yii::$app->session->get('UserCode'), 4, '0', STR_PAD_LEFT) . $key;
    }

    public function validateAlphaNumber($model, $attribute, $params, $check_char = false) {
        if (!empty($model->$attribute)) {
            if ($check_char) {
                if (!preg_match('/^(?=.*[a-zA-Z])[a-zA-Z0-9 ]+$/', $model->$attribute)) {
                    $model->addError($attribute, Yii::t('app', $model->getAttributeLabel($attribute) . ' should contain atleast one character and no special characters'));
                    return false;
                }
            } else if (!preg_match('/^[a-zA-Z0-9 ]+$/', $model->$attribute)) {
                $model->addError($attribute, Yii::t('app', $model->getAttributeLabel($attribute) . ' should not contain the special characters'));
                return false;
            }
        }
    }

    public function vaildateMobileNumbers($model, $attribute, $params) {
        if (isset($model->$attribute) && $model->$attribute != '')
            if (!preg_match('/^[0-9]{10}$/', $model->$attribute)) {
                $model->addError($attribute, Yii::t('app', $model->getAttributeLabel($attribute) . ' must contain exactly 10 digits.'));
            }
    }

    public function validateAlphaNumberOnly($model, $attribute, $params, $check_char = false) {
        if (!empty($model->$attribute)) {
            if ($check_char) {
                if (!preg_match('/^(?=.*[a-zA-Z])[a-zA-Z0-9]+$/', $model->$attribute)) {
                    $model->addError($attribute, Yii::t('app', $model->getAttributeLabel($attribute) . ' should contain atleast one character and no special characters'));
                    return false;
                }
            } else if (!preg_match('/^[a-zA-Z0-9]+$/', $model->$attribute)) {
                $model->addError($attribute, Yii::t('app', $model->getAttributeLabel($attribute) . ' should not contain the special characters'));
                return false;
            }
        }
    }

    public function vaildateMaxNumbers($model, $attribute, $params, $length) {
        if (!empty($model->$attribute)) {
//            if (!preg_match('/^[0-9]{1, ' . $length . '}$/', $model->$attribute)) {
//                $model->addError($attribute, Yii::t('app', $model->getAttributeLabel($attribute) . ' must be a number.'));
//            }
        }
    }

    public function underScoreToCamelCase($str = '', $remove_space = false) {
        $str = ucwords(str_replace('_', ' ', $str));
        if ($remove_space) {
            $str = str_replace(' ', '', $str);
        }
        return $str;
    }

    public function validatePancard($model, $attribute, $params) {
        if (!empty($model->$attribute))
            if (!preg_match('/^([a-zA-Z]){5}([0-9]){4}([a-zA-Z]){1}?$/', $model->$attribute)) {
                $model->addError($attribute, Yii::t('app', 'Invalid ' . $model->getAttributeLabel($attribute) . '. e.g. "AAAPL1234C".'));
            }
    }

    public function validateAadharCard($model, $attribute) {
        if (!empty($model->$attribute))
            if (!preg_match('/^[0-9]{12}$/', $model->$attribute)) {
                $model->addError($attribute, Yii::t('app', 'Invalid ' . $model->getAttributeLabel($attribute) . '.'));
                return false;
            }
    }

    public function filterByDate($query, $model, $from_date = '', $to_date = '') {
        $model_class = (new \ReflectionClass($model))->getShortName();
        $filter_model = new SearchFilter();
        $filter_data = $filter_model->getRecord($model_class);
        if (!empty($filter_data)) {
            $filters = $filter_data['filter'];
            $q_param = Yii::$app->request->queryParams;
            if (isset($q_param[$model_class])) {
                $data = $q_param[$model_class];
                isset($data['f_from_date']) ? $model->f_from_date = $data['f_from_date'] : NULL;
                isset($data['f_to_date']) ? $model->f_to_date = $data['f_to_date'] : NULL;
            }
            $tablename = $model->tableSchema->fullName;
            if (!empty($from_date) && empty($to_date)) {
                if (!empty($model->f_from_date) && !empty($model->f_to_date)) {
                    $query->andFilterWhere(['between', 'CAST(' . $from_date . ' AS DATE)', date('Y-m-d', strtotime($model->f_from_date)), date('Y-m-d', strtotime($model->f_to_date))]);
                }
            }
            if (!empty($from_date) && !empty($to_date)) {
                if (!empty($model->f_from_date) && !empty($model->f_to_date)) {
                    $query->andFilterWhere(['or', ['between', 'CAST(' . $from_date . ' AS DATE)', date('Y-m-d', strtotime($model->f_from_date)), date('Y-m-d', strtotime($model->f_to_date))], ['between', 'CAST(' . $to_date . ' AS DATE)', date('Y-m-d', strtotime($model->f_from_date)), date('Y-m-d', strtotime($model->f_to_date))]]);
                }
            }
//            if (!empty($from_date) && !empty($to_date)) {
//                if (!empty($model->f_from_date)) {
//                    $query->andFilterWhere(['>=', 'CAST(' . $from_date . ' AS DATE)', date('Y-m-d', strtotime($model->f_from_date))]);
//                }
//                if(!empty($model->f_to_date)){
//                    $query->andFilterWhere(['<=', 'CAST(' . $to_date . ' AS DATE)', date('Y-m-d', strtotime($model->f_to_date))]);
//                }
//            }
        }
    }

    public function filterByOrgOld($query, $model, $project_code = 'project_code', $org_master_code = 'org_master_code') {
        $model_class = (new \ReflectionClass($model))->getShortName();
        $filter_model = new SearchFilter();
        $filter_data = $filter_model->getRecord($model_class);
        if (!empty($filter_data)) {
            $filters = $filter_data['filter'];
            $q_param = Yii::$app->request->queryParams;
            if (isset($q_param[$model_class])) {
                $data = $q_param[$model_class];
                isset($data['f_project_code']) ? $model->f_project_code = $data['f_project_code'] : NULL;
                isset($data['f_company_code']) ? $model->f_company_code = $data['f_company_code'] : NULL;
                isset($data['f_party_code']) ? $model->f_party_code = $data['f_party_code'] : NULL;
            }
            $org_codes = [];
            if (in_array('f_party_code', $filters)) {
                if (!empty($model->f_party_code)) {
                    $command = Yii::$app->db->createCommand('SELECT * from [F_ORG_DETAILS](' . $model->f_party_code . ')');
                    $org_codes = $command->queryAll();
                }
            }
            if (in_array('f_company_code', $filters)) {
                if (!empty($model->f_company_code) && empty($org_codes)) {
                    $command = Yii::$app->db->createCommand('SELECT * from [F_ORG_DETAILS](' . $model->f_company_code . ')');
                    $org_codes = $command->queryAll();
                }
            }
            if (!empty($org_codes)) {
                $org_codes = array_map(function($e) {
                    return $e['code'];
                }, $org_codes);
            }

            $tablename = $model->tableSchema->fullName;
            if (in_array('f_project_code', $filters)) {
                if (!empty($model->f_project_code)) {
                    $query->andFilterWhere([$tablename . '.' . $project_code => $model->f_project_code]);
                }
            }
            if (!empty($org_codes)) {
                $query->andFilterWhere([$tablename . '.' . $org_master_code => $org_codes]);
            }
//            if (!empty($from_date) && empty($to_date)) {
//                if (!empty($model->f_from_date) && !empty($model->f_to_date)) {
//                    $query->andFilterWhere(['between', 'CAST(' . $from_date . ' AS DATE)', date('Y-m-d', strtotime($model->f_from_date)), date('Y-m-d', strtotime($model->f_to_date))]);
//                }
//            }
        }
    }

    public function filterByOrg($query, $model, $filter_type = 'ORGANISATION', $filter_key = 'org_master_code', $project_code = 'project_code') {
        $model_class = (new \ReflectionClass($model))->getShortName();
        $filter_model = new SearchFilter();
        $filter_data = $filter_model->getRecord($model_class);
        $tablename = $model->tableSchema->fullName;
        if ($filter_type) {
            if ($filter_type == 'ORGANISATION') {
                $query->andFilterWhere([$tablename . '.' . $filter_key => $this->getUserParentChildOrg()]);
            } else if ($filter_type == 'USER') {
                $query->leftJoin('tbl_user_organization_mapping uo', 'uo.user_code = [' . $tablename . '].' . $filter_key);
                $query->andFilterWhere(['uo.organization_code' => $this->getUserParentChildOrg()]);
            } else if ($filter_type == 'EMPLOYEE') {
                $query->leftJoin('user um', 'um.refference_code = [' . $tablename . '].' . $filter_key);
                $query->leftJoin('tbl_user_organization_mapping uo', 'uo.user_code =um.user_code ');
                $query->andFilterWhere(['uo.organization_code' => $this->getUserParentChildOrg()]);
            }
        }
        if ($model->hasAttribute('created_at')) {
            $query->orderBy($tablename . '.created_at DESC');
        } else {
            $primarykey = $model->tableSchema->primaryKey[0];
            $query->orderBy($tablename . '.' . $primarykey . ' DESC');
        }

        if (!empty($filter_data)) {
            $filters = $filter_data['filter'];
            $q_param = Yii::$app->request->queryParams;
            if (isset($q_param[$model_class])) {
                $data = $q_param[$model_class];
                isset($data['f_project_code']) ? $model->f_project_code = $data['f_project_code'] : NULL;
                isset($data['f_company_code']) ? $model->f_company_code = $data['f_company_code'] : NULL;
                isset($data['f_party_code']) ? $model->f_party_code = $data['f_party_code'] : NULL;
            }
            $org_codes = [];
            if (in_array('f_party_code', $filters)) {
                if (!empty($model->f_party_code)) {
                    $command = Yii::$app->db->createCommand('SELECT * from [F_ORG_DETAILS](' . $model->f_party_code . ')');
                    $org_codes = $command->queryAll();
                }
            }
            if (in_array('f_company_code', $filters)) {
                if (!empty($model->f_company_code) && empty($org_codes)) {
                    $command = Yii::$app->db->createCommand('SELECT * from [F_ORG_DETAILS](' . $model->f_company_code . ')');
                    $org_codes = $command->queryAll();
                }
            }
            if (!empty($org_codes)) {
                $org_codes = array_map(function($e) {
                    return $e['code'];
                }, $org_codes);
            }

            if (in_array('f_project_code', $filters)) {
                if (!empty($model->f_project_code)) {
                    $query->andFilterWhere([$tablename . '.' . $project_code => $model->f_project_code]);
                }
            }
            if (!empty($org_codes)) {
                $query->andFilterWhere([$tablename . '.' . $filter_key => $org_codes]);
            }
        }
        $query->distinct();
    }

    public function checkDirectory($path, $permission = '0755') {
        if (file_exists($path)) {
            if (!is_dir($path)) { //if file is already present, but it's not a dir
                if (mkdir($path, $permission, true) == false) {
                    die('Failed to create folders...' . $path);
                    return false;
                }
            }
        } else { //no file exists with this name
            if (mkdir($path, $permission, true) == false) {
                die('Failed to create folders...' . $path);
                return false;
            }
        }
        return true;
    }

    public function getGeneralMasterName($master_code) {
        $model = new TblGeneralMaster();
        $model->master_code = $master_code;
        $data = $model->getMasterData();
        $value = '';
        if (!empty($data)) {
            $value = $data->field_value;
        }
        return $value;
    }

    function distanceCalculation($point1_lat, $point1_long, $point2_lat, $point2_long, $unit = 'km', $decimals = 2) {
        // Calculate the distance in degrees
        $degrees = rad2deg(acos((sin(deg2rad($point1_lat)) * sin(deg2rad($point2_lat))) + (cos(deg2rad($point1_lat)) * cos(deg2rad($point2_lat)) * cos(deg2rad($point1_long - $point2_long)))));
        if (is_nan($degrees)) {
            $degrees = 0;
        }
        // Convert the distance in degrees to the chosen unit (kilometres, miles or nautical miles)
        switch ($unit) {
            case 'km':
                $distance = $degrees * 111.13384; // 1 degree = 111.13384 km, based on the average diameter of the Earth (12,735 km)
                break;
            case 'mi':
                $distance = $degrees * 69.05482; // 1 degree = 69.05482 miles, based on the average diameter of the Earth (7,913.1 miles)
                break;
            case 'nmi':
                $distance = $degrees * 59.97662; // 1 degree = 59.97662 nautic miles, based on the average diameter of the Earth (6,876.3 nautical miles)
        }
        return round($distance, $decimals);
    }

    public function getAttachment($module_name, $reference_code, $link = TRUE, $OnlyData = FALSE, $remarks = NULL, $downloadOnly = false) {
        $model_name = Yii::$app->path->define('TblAttachment');
        $model = new $model_name();
        $model->module_name = $module_name;
        $model->module_code = $reference_code;
        $model->remarks = $remarks;
        $attachment = $model->getData();
        if ($OnlyData) {
            return $attachment;
        }

        if ($attachment) {
            if ($downloadOnly) {
                return Html::a('<i class="fa fa-download"></i>', $attachment[0]->attachment, [
                            'title' => 'Download',
                            'download' => $reference_code . $attachment[0]->attachment_type,
                ]);
            } else if ($link) {
                return Html::a(Html::img($attachment[0]->thumbnail, ['class' => 'thumbnail_image', 'alt' => '']), $attachment[0]->attachment, [
//                            'title' => 'Download',
                            'class' => 'image-popup-no-margins',
                            'download' => $attachment[0]->attachment_type,
                ]);
            } else {
                return Html::img($attachment[0]->attachment, ['class' => 'img-responsive disp_image', 'alt' => '']);
            }
        }
        return "";
    }

    public function array_flatten($array, $isKey = '') {
        if (!is_array($array)) {
            return FALSE;
        }
        $result = array();
        foreach ($array as $key => $value) {
            if (is_array($value)) {
                if (!empty($isKey))
                    $result = $result + $this->array_flatten($value);
                else
                    $result = array_merge($result, $this->array_flatten($value));
            }
            else {
                $result[$key] = $value;
            }
        }
        return $result;
    }

    public function UserFilter($query, $model, $field_name = 'user_code') {
        $tablename = $model->tableSchema->fullName;
        $user = NULL;
        if (!empty(\Yii::$app->session['PARTY'])) {
            $party = explode(',', \Yii::$app->session['PARTY']);
            $mapping = new TblUserOrganizationMapping();
            $mapping->organization_code = $party;
            $mapping->organization_type = 'PARTY';
            $user = $mapping->getOrgUsers();
        }
        $query->andFilterWhere([$tablename . '.' . $field_name => $user]);
    }

    public function getUserParentChildOrg($user_code = NULL, $org_type = NULL) {
        $model = new TblOrganisationMaster();
        return $model->getUserParentChildOrg($user_code, $org_type);
    }

    public function getOrgDetail($data) {
        $model = new TblOrganisationMaster();
        $child_type = Yii::$app->general->getmultiforeignkey($data->orgMasterCode, ['orgMasterType'], 'field_value');
        $child_code = $data->org_master_code;
        $data = $model->getSequenceData($child_type, $child_code);
        $str = '';
        if (!empty($data)) {
            $i = 1;
            $count = count($data);
            foreach ($data as $key => $value) {
                $str .= '<span class="height-20"><b>' . Yii::t('app', $key) . '</b>:: ' . $value . '</span>';
                if ($i != $count) {
                    $str .= '</br>';
                }
            }
        }
        return $str;
    }

    public function generateAlert($alert_data = [], $save = TRUE) {
        $model = new TblAlertNotification();
        $model->setAttributes($alert_data);
        $datetime = date('Y-m-d H:i:s');
        $model->status = 'N';
        $model->send_status = '0';
        $model->entry_datetime = $datetime;
        if ($save) {
            $model->save();
        } else {
            return $model;
        }
    }

    public function SelfChildOrgType() {
        $organisation = [];
        $org_type = Yii::$app->session['organizations_type'];
        $organisation[] = 'PROJECT';
        switch ($org_type) {
            case 'MCC':
                $organisation[] = 'COMPANY';
                $organisation[] = 'PARTY';
                $organisation[] = 'PLANT';
                break;
            case 'PLANT':
                $organisation[] = 'COMPANY';
                $organisation[] = 'PARTY';
                break;
            case 'PARTY':
                $organisation[] = 'COMPANY';
                break;
        }
        return $organisation;
    }

    public function getListType() {
        $listType = !empty(Yii::$app->session->get('list_type')) ? Yii::$app->session->get('list_type') : '';
        return $listType;
    }

    public function validateEmail($model, $attribute, $params, $check_char = false) {
        if (!empty($model->$attribute)) {
            $model->$attribute = trim($model->$attribute, ",");
            $error = false;
            $err_msg = '';
            $existEmail = [];
            $sameEmail = false;
            $emails = explode(',', $model->$attribute);
            foreach ($emails as $email) {
                if (in_array($email, $existEmail)) {
                    $sameEmail = true;
                }
                $existEmail[] = $email;
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = true;
                    $err_msg = empty($err_msg) ? $err_msg . $email : $err_msg . ',' . $email;
                }
            }
            if ($error) {
                $err_msg = $err_msg . ' ' . Yii::t('app', 'is Invalid.');
            }
            if ($sameEmail) {
                $msg = Yii::t('app', 'Please remove duplicate emails.');
                $err_msg = empty($err_msg) ? $msg : $err_msg . ' ' . $msg;
            }
            if ($error || $sameEmail) {
                $model->addError($attribute, $err_msg);
            }
        }
    }

    public function getWarranty($productCode, $sr_no, $Fromdate) {
        $model = new TblDispatchDetail();
        $data = $model->getDispDetailData($productCode, $sr_no);
        $DayCount = 0;
        if (!empty($data)) {
            if (!empty($data->warranty_till_date && !empty($Fromdate))) {
                $tillDate = date_create(date('Y-m-d', strtotime($data->warranty_till_date)));
                $Date = date_create(date('Y-m-d', strtotime($Fromdate)));
                $diff = date_diff($tillDate, $Date);
                $DayCount = $diff->format("%a");
            }
        }
        return $DayCount . ' Days';
    }

    public function base64url_encode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    public function base64url_decode($data) {
        if (in_array(explode('/', $data)[0], ['webservice']) || $data == 'general/default/help-manual') {
            return $data;
        }
        return base64_decode(str_pad(strtr($data, '-_', '+/'), strlen($data) % 4, '=', STR_PAD_RIGHT));
    }

    public function getName($table_name, $compare_key, $compare_value, $select_name_key) {
        $query = 'select ' . $select_name_key . ' from ' . $table_name . ' where ' . $compare_key . ' = ' . $compare_value;
        $createQuery = Yii::$app->db->createCommand($query);
        $data = $createQuery->queryAll();
        return !empty($data[0][$select_name_key]) ? $data[0][$select_name_key] : '';
    }

    public function validatePassword($model, $attribute, $params) {
        if (!empty($model->$attribute)) {
            if (preg_match('/^[a-zA-Z ]+$/', $model->$attribute)) {
                $model->addError($attribute, Yii::t('app', $model->getAttributeLabel($attribute) . ' should not contain the alphabets.'));
            }
        }
    }

    public function validateName($model, $attribute, $params) {
        if (!empty($model->$attribute)) {
            if (!preg_match('/^(?=.*[a-zA-Z])[a-zA-Z ]+$/', $model->$attribute)) {
                $model->addError($attribute, Yii::t('app', $model->getAttributeLabel($attribute) . ' should contain atleast one character and no special characters'));
            }
        }
    }

    public function getDependKey($label = '') {
        $data = [
            'machine_type' => ['depend_key' => 'complaint_type', 'prompt' => Yii::t('app', 'Select Complaint Type'), 'disp_value' => Yii::t('app', 'Machine')],
            'spare_type' => ['depend_key' => 'machine_type', 'prompt' => Yii::t('app', 'Select Machine'), 'disp_value' => Yii::t('app', 'Spare')],
        ];
        return !empty($data[$label]) ? $data[$label] : $data;
    }

    public function setAttachment(&$child, $detailModel, $detail_key_array, $module_code = '') {
        $uploads = UploadedFile::getInstancesByName("file");
        $auto_inc = 0;
        foreach ($uploads as $key => $file) {
            $without_extension = pathinfo($file->name, PATHINFO_FILENAME);
            $validFile = isset($detail_key_array[$without_extension]) ? $detail_key_array[$without_extension] : $module_code;
            if (!empty($validFile)) {

                $file_name = $file->name;
                $path = Yii::$app->basePath . '/' . Yii::$app->params['import_image_path'] . '/' . $file_name; //Generate your save file path here;
                if ($file->saveAs($path)) {
                    $modelAttachment = new TblAttachment();
                    $modelAttachment->scenario = 'register';
                    $modelAttachment->attachment_code = (string) Yii::$app->general->getUniqueKey($auto_inc);
                    $file = Yii::$app->urlManager->createAbsoluteUrl('') . 'web/images/' . $file_name;
                    $modelAttachment->attachment = $file;
                    $modelAttachment->module_name = $detailModel->tableSchema->name;
                    $modelAttachment->module_code = !empty($module_code) ? $module_code : $validFile;
                    $ext = pathinfo($file_name, PATHINFO_EXTENSION);
                    $modelAttachment->remarks = 'CUSTOMERAPP';
                    $modelAttachment->attachment_type = $ext;
                    // save thumbnail
                    $imagePath = Yii::getAlias('@webroot') . '/' . Yii::$app->params['import_image_path'];
                    $thumbnail_path = $imagePath . 'thumbnail';
                    $thumbnail_base_path = Yii::$app->urlManager->createAbsoluteUrl('') . Yii::$app->params['import_image_path'] . 'thumbnail';
                    if (Yii::$app->general->checkDirectory($thumbnail_path)) {
                        list($width, $height) = getimagesize($file);
                        $data = Image::thumbnail($file, 60, 60)->save($thumbnail_path . '/' . $file_name, ['quality' => 100]);
                        $modelAttachment->thumbnail = $thumbnail_base_path . '/' . $file_name;
                    }
                    $child[] = $modelAttachment;
                    $auto_inc++;
                }
            }
        }
    }

    public function validateDatePeriod($model, $attribute, $from_date, $to_date, $check_days = 360) {
        if (!empty($from_date) && !empty($to_date)) {
            $fDate = date('Y-m-d', strtotime($from_date));
            $tDate = date('Y-m-d', strtotime($to_date));
            if ($tDate < $fDate) {
                $model->addError($attribute, Yii::t('app/validation', 'To Date must be greater than From Date'));
                return false;
            } else {
                $fDate = date_create($fDate);
                $tDate = date_create($tDate);
                $diff = date_diff($fDate, $tDate);
                $DayCount = $diff->format("%a");
                $DayCount = $DayCount + 1;
                if ($DayCount > $check_days) {
                    $model->addError($attribute, Yii::t('app/validation', 'Day Difference can not be greater than ' . $check_days . ' Days.'));
                    return false;
                }
            }
            return TRUE;
        }
        return false;
    }

    public function validateBeneficiary($model, $attribute, $params) {
        if (!empty($model->$attribute))
            if (!preg_match('/^[a-zA-Z]+(\s{1}+[a-zA-Z]+)*$/', $model->$attribute)) {
                $model->addError($attribute, Yii::t('app/validation', $model->getAttributeLabel($attribute) . ' Is Invalid'));
                return false;
            }
    }

}

?>
