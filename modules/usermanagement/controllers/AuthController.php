<?php

namespace app\modules\usermanagement\controllers;

use Yii;
use app\modules\usermanagement\models\LoginForm;
use app\modules\usermanagement\models\User;
use webvimark\modules\UserManagement\models\forms\ChangeOwnPasswordForm;
use app\modules\sms\models\TblAlertTemplate;

class AuthController extends \webvimark\modules\UserManagement\controllers\AuthController {

    public function actionLogin() {
        $this->layout = "@app/themes/eipl\layouts\loginLayout.php";
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }
        $model = new LoginForm();
        if (Yii::$app->request->isAjax AND $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($model->load(Yii::$app->request->post())) {
            $model->username = \Yii::$app->general->base64url_decode($model->username);
            $model->password = \Yii::$app->general->base64url_decode($model->password);
            if ($model->login()) {
                return $this->goBack();
            }
        }
        return $this->renderIsAjax('login', compact('model'));
    }

    public function actionChangeOwnPassword() {
        if (Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $user = User::getCurrentUser();

        if ($user->status != User::STATUS_ACTIVE) {
            throw new ForbiddenHttpException();
        }

        $model = new ChangeOwnPasswordForm(['user' => $user]);


        if (Yii::$app->request->isAjax AND $model->load(Yii::$app->request->post())) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ActiveForm::validate($model);
        }

        if ($model->load(Yii::$app->request->post()) AND $model->changePassword()) {
            Yii::$app->user->logout();
            return $this->redirect(Yii::$app->homeUrl);
//            return $this->renderIsAjax('changeOwnPasswordSuccess');
        }

        return $this->renderIsAjax('changeOwnPassword', compact('model'));
    }

    public function actionForgetPassword() {
        $this->layout = "@app/themes/eipl\layouts\loginLayout.php";
        $model = new User();
        $model->scenario = 'forgetPsd';
        $sentOtp = false;
        if (Yii::$app->request->post()) {
            $model->load(Yii::$app->request->post());
            $modelData = $model->findOne(['username' => $model->username, 'mobile_no' => $model->mobile_no]);
            if (!empty($modelData)) {
                $model = $modelData;
                $model->load(Yii::$app->request->post());
                if (Yii::$app->session->get('otp_code')) {
                    $model->scenario = 'verifyOtp';
                } else {
                    $otp = rand(1000, 9999);
                    Yii::$app->session->set('otp_code', $otp);
//                    $message = 'Dear Your OTP Pin is ' . $otp . '. Enter this pin to reset password.';
                    $templateModel = new TblAlertTemplate();
                    $templateData = $templateModel->getMessage('SMS', 'password_reset');
                    $message = str_replace('{otp}', $otp, $templateData->message);
                    $sms_data = [];
                    $sms_data['refecence_code'] = (string) $model->id;
                    $sms_data['module_type'] = 'reset_password';
                    $sms_data['template_id'] = $templateData->header_info;
                    Yii::$app->general->saveAlertNotification($model->mobile_no, $message, $sms_data, true);
                }
                if ($model->validate() && !empty($model->otp_code)) {
                    $otpCode = Yii::$app->session->get('otp_code');
                    if ($model->otp_code == $otpCode) {
                        if ($model->save()) {
                            return $this->redirect(['login']);
                        }
                    } else {
                        $model->addError('otp_code', Yii::t('app', 'Please enter valid OTP.'));
                    }
                }
                $sentOtp = true;
            } else {
                $model->addError('mobile_no', Yii::t('app', 'Please enter valid Information.'));
            }
        } else {
            Yii::$app->session->remove('otp_code');
        }
        return $this->renderIsAjax('forget_password', ['model' => $model, 'sentOtp' => $sentOtp]);
    }

}
