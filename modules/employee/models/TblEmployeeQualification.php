<?php

namespace app\modules\employee\models;

use Yii;

/**
 * This is the model class for table "tbl_employee_qualification".
 *
 * @property string $employee_qualification_code
 * @property string $qualification_code
 * @property string $exam_body
 * @property string $institute
 * @property string $medium
 * @property string $result_type_code
 * @property string $result
 * @property string $major_subject
 * @property string $passing_year
 * @property string $duration
 * @property string $employee_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblEmployeeQualification extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_employee_qualification';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
            [['employee_qualification_code'], 'required'],
            [['employee_qualification_code', 'qualification_code', 'exam_body', 'institute', 'medium', 'result_type_code', 'result', 'major_subject', 'duration', 'employee_code', 'created_by', 'updated_by'], 'string'],
            [['passing_year', 'created_at', 'updated_at'], 'safe'],
            [['employee_qualification_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'employee_qualification_code' => Yii::t('app', 'Employee Qualification Code'),
            'qualification_code' => Yii::t('app', 'Qualification Code'),
            'exam_body' => Yii::t('app', 'Exam Body'),
            'institute' => Yii::t('app', 'Institute'),
            'medium' => Yii::t('app', 'Medium'),
            'result_type_code' => Yii::t('app', 'Result Type Code'),
            'result' => Yii::t('app', 'Result'),
            'major_subject' => Yii::t('app', 'Major Subject'),
            'passing_year' => Yii::t('app', 'Passing Year'),
            'duration' => Yii::t('app', 'Duration'),
            'employee_code' => Yii::t('app', 'Employee Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

}
