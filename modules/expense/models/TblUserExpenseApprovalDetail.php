<?php

namespace app\modules\expense\models;

use Yii;
use yii\web\NotFoundHttpException;
use app\modules\usermanagement\models\User;

/**
 * This is the model class for table "tbl_user_hirarchy_level".
 *
 * @property string $user_code
 * @property string $reviewed_date
 * @property int $level
 * @property string $expense_detail_code
 * @property string $reviewed_amount
 * @property string $reviewed_by
 * @property string $reviewed_remarks
 */
class TblUserExpenseApprovalDetail extends \app\models\ChildModel
{
    public $level_type,$role;
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tbl_user_expense_approval_detail';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['expense_detail_code', 'reviewed_amount', 'reviewed_by', 'reviewed_remarks'], 'string'],
            [['reviewed_date','user_code'], 'safe'],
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
            'reviewed_date' => Yii::t('app', 'Reviewed Date'),
            'level' => Yii::t('app', 'Level'),
            'expense_detail_code' => Yii::t('app', 'Expense Detail Code'),
            'reviewed_by' => Yii::t('app', 'Reviewed By'),
            'reviewed_remarks' => Yii::t('app', 'Reviewed Remarks'),
            'reviewed_amount' => Yii::t('app', 'Reviewed Amount'),
        ];
    }

    public function findModel($user_code) {
        if (($model = TblUserExpenseApprovalDetail::find()->where(['user_code' => $user_code])->all()) !== null) {
            return $model;
        }
        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    public function getAmount($expense_code,$level) {
        if (($amount = TblUserExpenseApprovalDetail::find('reviewed_amount')->where(['expense_detail_code' => $expense_code])->andWhere(['level' => $level])->one()) !== null) {
            return $amount->reviewed_amount;
        }
        return null;
    }

    public function getRemarks($expense_code,$level) {
        if (($amount = TblUserExpenseApprovalDetail::find('reviewed_remarks')->where(['expense_detail_code' => $expense_code])->andWhere(['level' => $level])->one()) !== null) {
            return $amount->reviewed_remarks;
        }
        return null;
    }

    public function getReviewedBy($expense_code,$level) {
        if (($amount = TblUserExpenseApprovalDetail::find('reviewed_by')->where(['expense_detail_code' => $expense_code])->andWhere(['level' => $level])->one()) !== null) {
            if($amount->reviewed_by!=null){
                $username=User::find(['name'])->where(['id' => $amount->reviewed_by])->one();
                return $username->name;
            }
        }
        return null;
    }
}