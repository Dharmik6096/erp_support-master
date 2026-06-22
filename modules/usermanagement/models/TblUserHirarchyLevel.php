<?php

namespace app\modules\usermanagement\models;

use Yii;
use yii\web\NotFoundHttpException;

/**
 * This is the model class for table "tbl_user_hirarchy_level".
 *
 * @property string $user_code
 * @property string $created_at
 * @property int $level
 * @property string $role
 * @property string $created_by
 * @property string $updated_by
 */
class TblUserHirarchyLevel  extends \app\models\ChildModel
{
    public $level_type,$role;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_user_hirarchy_level';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['role_id', 'created_by', 'updated_by'], 'string'],
            [['created_at','user_code'], 'safe'],
            [['level'], 'integer'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'user_code' => Yii::t('app', 'User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'level' => Yii::t('app', 'Level'),
            'role_id' => Yii::t('app', 'Role'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_by' => Yii::t('app', 'Updated By'),
        ];
    }

    public function findModel($user_code) {
        if (($model = TblUserHirarchyLevel::find()->where(['user_code' => $user_code])->orderBy(['level' => SORT_ASC])->all()) !== null) {
            return $model;
        }
        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
    
    public function findLevel($user_code,$role) {
        
        if (($model = TblUserHirarchyLevel::find()->where(['user_code' => $user_code])->andWhere(['role_id' => $role])->all()) !== null) {
            return $model;
        }
        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function findMaxLevel($user_code) {
        if (($model = TblUserHirarchyLevel::find()->where(['user_code' => $user_code])->max('level')) !== null) {
            return $model;
        }
        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}