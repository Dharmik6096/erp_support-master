<?php

namespace app\controllers;

use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use app\models\ContactForm;
use yii\helpers\Json;
use app\modules\sms\models\TblAlertNotification;
use app\modules\travel\models\TblTravelDetails;
use app\modules\webservice\models\TblAppMasterCall;
use app\modules\webservice\models\TblAppMasterCallHistory;
use app\models\GeneralModel;
use app\modules\usermanagement\models\User;
use app\modules\sms\models\TblApiMaster;
use app\modules\organisation\models\TblOrganisationMaster;

//use webvimark\modules\UserManagement\models\User;

class SiteController extends Controller {

    public $freeAccessActions = ['alert-notification', 'get-data', 'parse-json', 'insert-complaint-report', 'sms-check', 'final-terms', 'final-privacy-policy', 'schema-refresh'];

    /**
     * {@inheritdoc}
     */
    public function behaviors() {

        return [
            'ghost-access' => [
                'class' => 'webvimark\modules\UserManagement\components\GhostAccessControl',
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions() {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex() {
        $model = new TblTravelDetails();
        $installation_data = [];
        $complaint_data = [];
        $complaint_spare_count_output = [];
        $installation_status_count_output = [];
        /*  $date = date('Y-m-d');
          $dateTime = date('Y-m-d H:i:s');
          $prevDatetime = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($dateTime)));
          $org_user = new User();
          $org_user_data = $org_user->getOrganizationUser();
          $org_user_data = array_keys($org_user_data);
          $currentData = $model->getCurrentData($date, $dateTime, $prevDatetime, $org_user_data);
          $notUser = [];
          if (!empty($currentData)) {
          $notUser = array_map(function($e) {
          return Yii::$app->general->getforeignkey($e->travelCode, 'user_code');
          }, $currentData);
          }
          $prevData = $model->getPrevData($date, $prevDatetime, $notUser, $org_user_data); */
        return $this->render('dashboard', [
                    'model' => $model,
                    // 'currentData' => $currentData,
                    //  'prevData' => $prevData,
                    'installation_data' => $installation_data,
                    //  'complaint_data' => $installation_data,
                    'complaint_data' => $complaint_data,
                    //  'output' => $output,
                    'complaint_spare_count_output' => $complaint_spare_count_output,
                    'installation_status_count_output' => $installation_status_count_output
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin() {
//        C:\wamp64\www\erp_support\themes\eipl\layouts\loginLayout.php
        $this->layout = "@app/themes/eipl\layouts\loginLayout.php";
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
                    'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout() {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    /**
     * Displays contact page.
     *
     * @return Response|string
     */
    public function actionContact() {
        $model = new ContactForm();
        if ($model->load(Yii::$app->request->post()) && $model->contact(Yii::$app->params['adminEmail'])) {
            Yii::$app->session->setFlash('contactFormSubmitted');

            return $this->refresh();
        }
        return $this->render('contact', [
                    'model' => $model,
        ]);
    }

    /**
     * Displays about page.
     *
     * @return string
     */
    public function actionAbout() {
        return $this->render('about');
    }

    public function actionDashboard() {
        return $this->render('dashboard');
    }

    public function actionServiceType() {
        return $this->render('service_type');
    }

    public function actionGetData() {
        if (isset($_POST['depdrop_parents']) && $_POST['depdrop_parents'][0] != '' && $_POST['depdrop_parents'][0] != 'Loading ...') {
            $cnt = 0;
            foreach ($_POST as $key => $val) {
                if ($cnt == 0) {
                    $cnt++;
                    continue;
                }
                $data = explode(',', $key);
            }
            $model_name = Yii::$app->path->define($data[0]);
            $model = new $model_name();
            $table_name = $model->tableName();
            $out = NULL;

            $query = $model->find()->select([$table_name . '.' . $data[6], $table_name . '.' . $data[7]]);
            $query->distinct();
            $key = $table_name . '.' . $data[1];
            if (!empty($data[5])) {
                $depend_model_name = Yii::$app->path->define($data[2]);
                $depend_model = new $depend_model_name();
                $depend_table_name = $depend_model->tableName();
                $query = $query->join('LEFT JOIN', $depend_table_name . ' as join_table', 'join_table.' . $data[4] . '=' . $table_name . '.' . $data[1]);
                $key = 'join_table.' . $data[5];
            }

            if (!empty($data[10])) {
                $innser_join_with = $data[11] == 'main_table' ? $table_name : $data[11];
                $query->join('INNER JOIN', $data[10] . ' as inner_join_table', 'inner_join_table.' . $data[12] . '=' . $innser_join_with . '.' . $data[13]);
                $inner_join_keys = explode('#', $data[14]);
                $date_one = explode('::', $inner_join_keys[0]);
                $date_two = !empty($inner_join_keys[1]) ? explode('::', $inner_join_keys[1]) : '';
                if (isset($date_one[1]) && $date_one[1] == 'date') {
                    $from_date = !empty($_POST['depdrop_parents'][1]) ? date('Y-m-d', strtotime($_POST['depdrop_parents'][1])) : date('Y-m-d');
                    $to_date = !empty($_POST['depdrop_parents'][2]) ? date('Y-m-d', strtotime($_POST['depdrop_parents'][2])) : $from_date;
                    if (!empty($date_two) && isset($date_two[1]) && $date_two[1] == 'date') {
                        $query->andWhere(['or', ['between', 'CAST(inner_join_table.' . $date_one[0] . ' AS DATE)', $from_date, $to_date], ['between', 'CAST(inner_join_table.' . $date_two[0] . ' AS DATE)', $from_date, $to_date]]);
                    } else {
                        $query->andWhere(['between', 'CAST(inner_join_table.' . $date_one[0] . ' AS DATE)', $from_date, $to_date]);
                    }
                }
            }

            $where = [];
            if ($data[6] == 'org_master_code') {
                $where[$table_name . '.org_master_code'] = Yii::$app->general->getUserParentChildOrg();
            }
            $records = $query->andWhere([$table_name . '.' . 'is_active' => 1, $key => $_POST['depdrop_parents'][0]])
                    ->andWhere($where);
            if ($data[0] == 'TblLocations') {
                $records->andWhere(['IS NOT', $table_name . '.location_type', NULL]);
            }
            $records = $records->all();

            foreach ($records as $key => $r) {
                $value = $r[$data[7]];
//                if ($display_code && $display_code != 'false') {
//                    $value.= ' - ' . substr($r[$data[3]], '-' . $display_code);
//                }
                $out[] = array('id' => $r[$data[6]],
                    'name' => $value);
            }
            if (!empty($out)) {
                $sortArray = array();
                foreach ($out as $array) {
                    foreach ($array as $key => $value) {
                        if (!isset($sortArray[$key])) {
                            $sortArray[$key] = array();
                        }
                        $sortArray[$key][] = $value;
                    }
                }
                array_multisort($sortArray['name'], SORT_NATURAL | SORT_FLAG_CASE, $out);
            }

            return Json::encode(['output' => $out, 'selected' => $data[8]]);
        }
        return Json::encode(['output' => '', 'selected' => '']);
    }

    public function actionAlertNotificationOld() {
        try {
            $url = \Yii::$app->params['notification_url'];
            $serverKey = \Yii::$app->params['notification_key'];
            $headers = array();
            $headers[] = 'Content-Type: application/json';
            $headers[] = 'Authorization: key=' . $serverKey;
            $model = new TblAlertNotification();
            $model->receiver_type = 'APP_NOTIFICATION';
            $modelData = $model->getData();
            $ids = array_map(function($e) {
                return $e->alert_notification_id;
            }, $modelData);
            $update = $model->updateSmsStatus($ids);
            foreach ($modelData as $data) {
                if (!empty($data->receiver_detail)) {
                    $notification = array('title' => $data->header_info, 'body' => $data->message, 'code' => $data->parent_code, 'sound' => 'default', 'badge' => '1');
                    $arrayToSend = array('registration_ids' => [$data->receiver_detail], 'data' => $notification, 'priority' => 'high');
                    $json = json_encode($arrayToSend);
                    $ch = curl_init();
                    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                    curl_setopt($ch, CURLOPT_URL, $url);
                    curl_setopt($ch, CURLOPT_POST, true);
                    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                    curl_setopt($ch, CURLOPT_POSTFIELDS, $json);
                    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
//Send the request
                    $response = curl_exec($ch);
//Close request
                    if ($response === FALSE) {
                        die('FCM Send Error: ' . curl_error($ch));
                    }
                    curl_close($ch);
                    $data->status = 'Y';
                    $data->send_status = 2;
                    $data->response_status = $response;
                    $data->response_datetime = date('Y-m-d H:i:s');
                    $data->save(FALSE);
                }
            }
        } catch (\yii\db\Exception $e) {
            print "Error!: " . $e->getMessage() . "<br/>";
        }
    }

    public function actionSetAppMasterUpdateCall() {
        try {
            $master_call_model = new TblAppMasterCall();
            $master_call_data = $master_call_model->getNotUpdatedData();
            if (!empty($master_call_data)) {
                $ids = array_map(function($e) {
                    return $e->master_call_id;
                }, $master_call_data);
            }
            $api_master = new TblApiMaster();
            $api_master->receiver_type = 'APP_NOTIFICATION';
            $api_master->operator_type = '1';
            $api_detail = $api_master->getAPI();
            $content_id = !empty($api_detail) ? $api_detail->api_master_id : NULL;
            $master_call_model->updateRecordStatus($ids);
            if (!empty($master_call_data)) {
                $activation_id = [];
                foreach ($master_call_data as $master_call_service) {
                    $master_call = [];
                    $childModel = [];
                    try {
                        $version = Yii::$app->general->getforeignkey($master_call_service->appActivation, 'version_no');
                        $version_model = '\\' . Yii::$app->path->define($version) . '\\' . strtoupper($version);

                        $data = $version_model::getLabels($master_call_service->request_url);
                        if (isset($data['checkdate']) && $data['checkdate'] == TRUE) {
                            $sp_param = [];
                            $sp_param = !empty($master_call_service->content) ? json_decode($master_call_service->content) : [];
                            $sp_data = \Yii::$app->general->getSpData($data['sp'], $sp_param);
                            $delete_check = Yii::$app->general->getforeignkey($master_call_service->appMasterServiceId, 'delete_check');
                            $delete_data = [];
                            if ($delete_check == 1) {
                                $delete_data = \Yii::$app->general->getSpData($data['sp'] . '_delete', $sp_param);
                            }
                            if (!empty($sp_data) || !empty($delete_data[0]['deleted_data'])) {
                                $this->updateParentMAsterService($master_call_service, $master_call, $childModel);
                                $historyModel = new TblAppMasterCallHistory();
                                Yii::$app->operation->history($master_call_service, $historyModel, 'UPDATE');
                                $childModel[] = $historyModel;
                                $master_call_service->is_updated = 1;
                                $master_call_service->content = null;
                                $master_call_service->last_datetime = null;
                                $master_call_service->deleted_data = !empty($delete_data) ? $delete_data[0]['deleted_data'] : NULL;
                                $master_call[] = $master_call_service;
                                if (!in_array($master_call_service->appActivation->activation_id, $activation_id) && $master_call_service->request_url != 'complaint/master-list') {
                                    $activation_id[] = $master_call_service->appActivation->activation_id;
                                    $alert_data = [];
                                    $alert_data['receiver_detail'] = $master_call_service->appActivation->device_id;
                                    $alert_data['receiver_type'] = 'APP_NOTIFICATION';
                                    $alert_data['message'] = 'Please update latest master data.';
                                    $alert_data['header_info'] = 'Master Call';
                                    $alert_data['module_type'] = 'master_update';
                                    $alert_data['content_id'] = $content_id;
                                    $master_call[] = Yii::$app->general->generateAlert($alert_data, FALSE);
                                }
                                $generalModel = new GeneralModel();
                                $transaction = $generalModel->saveTransaction($master_call, [], $childModel, ['Master Call', 'create']);
                                $master_call_service->updateSucessRecordStatus($master_call_service->master_call_id);
                            }
                        }
                    } catch (\yii\db\Exception $e) {
                        $master_call_service->updateSucessRecordStatus($master_call_service->master_call_id);
                        print "Error!: " . $e->getMessage() . "<br/>";
                    } catch (\Throwable $e) {
                        $master_call_service->updateSucessRecordStatus($master_call_service->master_call_id);
                        print "Error!: " . $e->getMessage() . "<br/>";
                    }
                }
            }
            echo 'Master Data Successfully Updated.';
        } catch (\yii\db\Exception $e) {
            print "Error!: " . $e->getMessage() . "<br/>";
        }
    }

    public function updateParentMAsterService($master_call_service, &$master_call, &$childModel) {
        $data = $master_call_service->appMasterServiceId;
        if (!empty($data) && !empty($data->parent_id)) {
            $master_id = explode(',', $data->parent_id);
            $model = new TblAppMasterCall();
            $model->activation_id = $master_call_service->activation_id;
            $modelData = $model->getParentData($master_id);
            foreach ($modelData as $updateModel) {
                $historyModel = new TblAppMasterCallHistory();
                Yii::$app->operation->history($updateModel, $historyModel, 'UPDATE');
                $childModel[] = $historyModel;
                $updateModel->is_updated = 1;
                $updateModel->content = null;
                $updateModel->last_datetime = null;
                $master_call[] = $updateModel;
            }
        }
    }

    public function actionLiveTracking($ajax = '') {
        $model = new TblTravelDetails();
        $date = date('Y-m-d');
        $dateTime = date('Y-m-d H:i:s');
        $prevDatetime = date('Y-m-d H:i:s', strtotime('-2 hours', strtotime($dateTime)));
        $org_user = new User();
        $org_user_data = $org_user->getOrganizationUser('', true);
        $org_user_data = array_keys($org_user_data);
        $currentData = $model->getCurrentData($date, $dateTime, $prevDatetime, $org_user_data);
        $notUser = [];
        if (!empty($currentData)) {
            $notUser = array_map(function($e) {
                return Yii::$app->general->getforeignkey($e->travelCode, 'user_code');
            }, $currentData);
        }
        $prevData = $model->getPrevData($date, $prevDatetime, $notUser, $org_user_data);
        if (empty($ajax)) {
            return $this->render('live_tracking', [
                        'currentData' => $currentData,
                        'prevData' => $prevData
            ]);
        } else {
            return $this->renderAjax('live_tracking_map', [
                        'currentData' => $currentData,
                        'prevData' => $prevData
            ]);
        }
    }

    public function actionAlertNotification() {
        try {
            $model = new TblAlertNotification();
            $modelData = $model->getData();
            $noti_ids = array_map(function($e) {
                return $e->alert_notification_id;
            }, $modelData);
            $update = $model->updateSmsStatus($noti_ids);
            foreach ($modelData as $row) {
                if (!empty($row->content_id) && !empty($row->receiver_detail)) {
                    try {
                        $send = '';
                        if ($row->receiver_type == 'SMS') {
                            $send = Yii::$app->sms->sendSms($row->content_id, $row->receiver_detail, $row->message, $row->template_id);
                        } else if ($row->receiver_type == 'APP_NOTIFICATION') {
                            $server_key = Yii::$app->general->getforeignkey($row->apiMasterCode, 'token');
                            $url = Yii::$app->general->getforeignkey($row->apiMasterCode, 'url');
                            $send = Yii::$app->sms->sendNotification($url, $server_key, $row->receiver_detail, $row->header_info, $row->message, $row->parent_code);
                        } else if ($row->receiver_type == 'EMAIL' && $row->send_mail == 1) {
                            $from = Yii::$app->general->getforeignkey($row->apiMasterCode, 'url');
                            $to = $row->receiver_detail;
                            $model = new TblOrganisationMaster();
                            $foreignKey = ($row->module_type == 'new_installation') ? $row->installationCode : $row->complaintCode;
                            $multiforeignKey = ($row->module_type == 'new_installation') ? 'organisationMasterCode' : 'orgMasterCode';
                            $org_master_code = Yii::$app->general->getforeignkey($foreignKey, 'org_master_code');
                            $org_type = Yii::$app->general->getmultiforeignkey($foreignKey, [$multiforeignKey, 'orgMasterType'], 'field_value');
                            $data = $model->getSequenceData($org_type, $org_master_code, TRUE);
                            $cc = !empty($data['email']) ? $data['email'] : '';
                            $otherMail = Yii::$app->general->getforeignkey($row->apiMasterCode, 'token');
                            $cc .= $otherMail != 'N/A' ? $otherMail : '';
                            $filename = '';
                            if ($row->has_attachment == 1) {
                                $controls = [];
                                ($row->module_type == 'new_installation') ? ($controls['p_installation_id'] = $row->parent_code) : ($controls['p_complaint_code'] = $row->parent_code);
                                $path = $row->file_path;
                                $filename = $row->filename . '-' . $row->parent_code . '.pdf';
                                $attachment = ChildController::printDocument($controls, $path, $filename, 'pdf', 'mail');
                            } else {
                                $attachment = FALSE;
                            }
                            $send = Yii::$app->sms->sendEmail($from, $to, $cc, $row->header_info, $row->message, $attachment, $filename);
                        }
                        $row->response_datetime = date('Y-m-d H:i:s');
                        $row->response_status = $send;
                        $row->send_status = 2;
                        $row->save(FALSE);
                    } catch (\Throwable $ex) {
                        $row->response_status = $ex->getMessage();
                        $row->send_status = 3;
                        $row->save(FALSE);
                    } catch (\yii\db\Exception $e) {
                        $row->send_status = 3;
                        $row->save(FALSE);
                    }
                } else {
                    $row->send_status = 3;
                    $row->save(FALSE);
                }
            }
        } catch (\yii\db\Exception $e) {
            print "Error!: " . $e->getMessage() . "<br/>";
        }
    }

    public function actionParseJson() {
        $model = new \app\modules\general\models\TblJsonParse();
        $modelData = $model->find()
                ->Where(['or', ['send_status' => 0], ['send_status' => NULL]])
                ->limit(50)
                ->all();
        $value = array_map(function($e) {
            return $e->record_id;
        }, $modelData);

        $model->updateAll(['send_status' => 1], ['record_id' => $value]);
        foreach ($modelData as $record) {
            $url = $record->url;
            $data = $record->json_text;
            $main_header = array("Content-Type: application/json", "Content-length: " . strlen($data));
            $header = $main_header;
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
            $result = curl_exec($ch);
            curl_close($ch);
            $res = json_decode($result);
            if (isset($res->data) && isset($res->data->errorId) && !empty($this->data->errorId)) {
                $record->send_status = 3;
            } else {
                $record->send_status = 2;
            }
            $record->transaction_error = $result;
            $record->save();
        }
    }

    public function actionInsertComplaintReport() {
        try {
            $ind_sp_name = 'sp_rpt_mis_insert_complaint_report';
            $current_date = date('Y-m-d');
            $to_date = date('Y-m-d', strtotime('-1 day', strtotime($current_date)));
            $sp_param = [];
            $sp_param[] = date('Y-m-d', strtotime('-1 month', strtotime($to_date)));
            $sp_param[] = $to_date;
            \Yii::$app->general->getSpData($ind_sp_name, $sp_param);
        } catch (\yii\db\Exception $e) {
            print "Error!: " . $e->getMessage() . "<br/>";
        }
    }

    public function actionSmsCheck() {
        $send = Yii::$app->bsmartsms->sendSmsPOST('9033205762', 'Hello Asmita');
        var_dump($send);
    }

    public function actionFinalPrivacyPolicy() {
        $this->layout = false;
        return $this->render('final_privacy_policy');
    }

    public function actionFinalTerms() {
        $this->layout = false;
        return $this->render('final_terms_condition');
    }

    public function actionSchemaRefresh() {
        Yii::$app->db->schema->refresh();
        echo 'Schema Refreshed';
    }

}
