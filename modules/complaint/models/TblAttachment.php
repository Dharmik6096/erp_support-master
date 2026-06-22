<?php

namespace app\modules\complaint\models;

use Yii;
use yii\imagine\Image;
use yii\helpers\Url;
use yii\web\UploadedFile;

/**
 * This is the model class for table "tbl_attachment".
 *
 * @property string $attachment_code
 * @property string $module_name
 * @property string $module_code
 * @property string $attachment_type
 * @property string $remarks
 * @property resource $attachment
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblAttachment extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_attachment';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['attachment_code'], 'required'],
            [['attachment_code', 'module_name', 'module_code', 'attachment_type', 'remarks', 'attachment', 'created_by', 'updated_by'], 'string'],
            [['created_at', 'updated_at', 'thumbnail'], 'safe'],
            [['attachment_code'], 'unique'],
            [['attachment_code'], 'saveImage', 'except' => ['create_expense', 'create_trip_transaction', 'register']],
            [['attachment_code'], 'replacePath'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'attachment_code' => Yii::t('app', 'Attachment Code'),
            'module_name' => Yii::t('app', 'Module Name'),
            'module_code' => Yii::t('app', 'Module Code'),
            'attachment_type' => Yii::t('app', 'Attachment Type'),
            'remarks' => Yii::t('app', 'Remarks'),
            'attachment' => Yii::t('app', 'Attachment'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function saveImage($attribute, $params) {
        try {
            $img = $this->attachment;
            $img_type = $this->attachment_type;
            $basePath = Yii::$app->urlManager->createAbsoluteUrl('') . Yii::$app->params['import_image_path'];
            $imagePath = Yii::getAlias('@webroot') . '/' . Yii::$app->params['import_image_path'];
            $imageName = $this->attachment_code . '.' . $img_type;
            $path = Yii::$app->general->checkDirectory($imagePath);
            $status = false;
            if ($path) {
                $file = $imagePath . $imageName;
                if (strpos(Yii::$app->request->headers['content-type'], 'multipart/form-data') === 0) {
                    $success = FALSE;
                    $upload_file = UploadedFile::getInstanceByName('file');
                    if ($upload_file->saveAs($file)) {
                        $success = TRUE;
                    }
                } else {
                    $img = str_replace('data:image/' . $img_type . ';base64,', '', $img);
                    $img = str_replace(' ', '+', $img);
                    $data = base64_decode($img);
                    $success = file_put_contents($file, $data);
                }
                if ($success) {
                    $thumbnail_base_path = $basePath . 'thumbnail';
                    $thumbnail_path = $imagePath . 'thumbnail';
                    if (Yii::$app->general->checkDirectory($thumbnail_path)) {
                        list($width, $height) = getimagesize($file);
                        $data = Image::thumbnail($file, 60, 60)->save($thumbnail_path . '/' . $imageName, ['quality' => 100]);
                        $this->thumbnail = $thumbnail_base_path . '/' . $imageName;
                    }
                }
                $status = $success ? true : false;
            }
        } catch (\Throwable $ex) {
            $this->addError($attribute, Yii::t('app', 'Attachment has already been taken/Invalid.'));
            return;
        }
        if ($status) {
            $this->attachment = $basePath . $imageName;
        } else {
            $this->addError($attribute, Yii::t('app', 'Invalid Attachment.'));
        }
    }

    public function getData() {
        $replaceServer = Yii::$app->params['attachment_server'];
        if (!empty($replaceServer)) {
            $currentServer = Yii::$app->request->serverName;
            return $this->find()->select(['attachment_code',
                                'module_name',
                                'module_code',
                                'attachment_type',
                                'remarks',
                                'attachment' => "REPLACE(attachment,'$replaceServer','$currentServer')",
                                'thumbnail' => "REPLACE(thumbnail,'$replaceServer','$currentServer')"])
                            ->where(['module_code' => $this->module_code, 'module_name' => $this->module_name])
                            ->andFilterWhere(['remarks' => $this->remarks])
                            ->orderBy('created_at desc')->all();
        }
        return $this->find()->where(['module_code' => $this->module_code, 'module_name' => $this->module_name])
                        ->andFilterWhere(['remarks' => $this->remarks])
                        ->orderBy('created_at desc')->all();
    }

    public function replacePath($attribute, $params) {
        if (!empty(Yii::$app->params['attachment_server'])) {
            //  $baseUrl = Url::base(true);
            // $projectPath = Url::base();
            // $baseUrl = str_replace($projectPath, '', $baseUrl);
            $currentServer = Yii::$app->request->serverName;
            $replaceServer = Yii::$app->params['attachment_server'];
            $this->attachment = str_replace($currentServer, $replaceServer, $this->attachment);
            $this->thumbnail = str_replace($currentServer, $replaceServer, $this->thumbnail);
        }
    }

    public function getRecord() {
        return $this->find()
                        ->where(['module_name' => $this->module_name, 'module_code' => $this->module_code])
                        ->one();
    }

}
