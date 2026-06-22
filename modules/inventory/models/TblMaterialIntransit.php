<?php

namespace app\modules\inventory\models;

use app\models\GeneralModel;
use Yii;
use app\modules\general\models\TblGeneralMaster;
use app\modules\usermanagement\models\User;
use app\modules\organisation\models\TblOrganisationMaster;
use yii\base\UserException;

/**
 * This is the model class for table "tbl_material_intransit".
 *
 * @property int $intransit_code
 * @property string $product_code
 * @property string $sr_no
 * @property int $qty
 * @property int $type
 * @property string $from_org_master_code
 * @property string $to_org_master_code
 * @property string $from_user_code
 * @property string $to_user_code
 * @property string $created_at
 * @property string $created_by
 * @property string $updated_at
 * @property string $updated_by
 */
class TblMaterialIntransit extends \app\models\ChildModel {

    /**
     * {@inheritdoc}
     */
    public static function tableName() {
        return 'tbl_material_intransit';
    }

    /**
     * {@inheritdoc}
     */
    public function rules() {
        return [
                [['product_code', 'sr_no', 'from_org_master_code', 'to_org_master_code', 'from_user_code', 'dispatch_date', 'to_user_code', 'created_by', 'updated_by'], 'string'],
                [['qty', 'type'], 'integer'],
                [['created_at', 'updated_at', 'intransit_code', 'remarks', 'lat_long', 'device_id', 'grep_no', 'password', 'invoice_no', 'dispatch_date', 'is_tag', 'spare_tag_no'], 'safe'],
                [['is_tag'], 'default', 'value' => 0]
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels() {
        return [
            'intransit_code' => Yii::t('app', 'Intransit Code'),
            'product_code' => Yii::t('app', 'Product'),
            'sr_no' => Yii::t('app', 'Sr No'),
            'qty' => Yii::t('app', 'Qty'),
            'type' => Yii::t('app', 'Type'),
            'from_org_master_code' => Yii::t('app', 'From Org'),
            'to_org_master_code' => Yii::t('app', 'To Org Master Code'),
            'from_user_code' => Yii::t('app', 'From User'),
            'to_user_code' => Yii::t('app', 'To User Code'),
            'created_at' => Yii::t('app', 'Created At'),
            'created_by' => Yii::t('app', 'Created By'),
            'updated_at' => Yii::t('app', 'Updated At'),
            'updated_by' => Yii::t('app', 'Updated By'),
            'dispatch_date' => Yii::t('app', 'Dispatch Date'),
        ];
    }

    /**
     * {@inheritdoc}
     * @return TblMaterialIntransitQuery the active query used by this AR class.
     */
    public static function find() {
        return new TblMaterialIntransitQuery(get_called_class());
    }

    public function ProcessMaterial($action_type, $material, $api_data = NULL, $remark = '', $save = false) {
        $saveModel = [];
        $deleteModel = [];
        $inc = 1;
        $transaction = \Yii::$app->db->beginTransaction();
        $master = [];
        $message = '';
        try {
            foreach ($material as $model) {
                $save_auto_accept_model = [];
                $delete_auto_accept_model = [];
                $record = new TblMaterialIntransit();
                $record->attributes = $model;
                $accept_qty = (int) $model['qty'];
                $record = TblMaterialIntransit::findOne($model['intransit_code']);
                if (!empty($record)) {
                    $old_qty = $record->qty;
                    $historyModel = new TblMaterialIntransitHistory();
                    if (!empty($record->sr_no) || $accept_qty == $old_qty) {
                        Yii::$app->operation->history($record, $historyModel, 'DELETE');
                        $deleteModel[] = $record;
                        $delete_auto_accept_model[] = $record;
                    } else {
                        Yii::$app->operation->history($record, $historyModel, 'UPDATE');
                        $record->qty = $old_qty - $accept_qty;
                        $saveModel[] = $record;
                        $save_auto_accept_model[] = $record;
                    }
                    $saveModel[] = $historyModel;
                    $save_auto_accept_model[] = $historyModel;
                    $stock = new TblMaterialStock();
                    $stock->attributes = $record->attributes;
                    $stock->user_code = $record->to_user_code;
                    $stock->org_master_code = $record->to_org_master_code;
                    $checkstock = $stock->getCurrentStock();
                    $old_stock = 0;
                    if (!empty($checkstock)) {
                        $stock = $checkstock;
                        $stock->invoice_no = $record->invoice_no;
                        $stock->grep_no = $record->grep_no;
                        $stock->dispatch_date = $record->dispatch_date;
                        $stock->remarks = $record->remarks;
                        $old_stock = $stock->qty;
                        $stock->qty += $accept_qty;
                    } else {
                        $stock->material_stock_code = Yii::$app->general->getUniqueKey($inc);
                        $stock->qty = $accept_qty;
                        $inc++;
                    }
                    $saveModel[] = $stock;
                    $save_auto_accept_model[] = $stock;
                    $stocktrn = new TblMaterialStockTransaction();
                    $stocktrn->material_stock_code = $stock->material_stock_code;
                    $stocktrn->attributes = $record->attributes;
                    $stocktrn->old_qty = $old_stock;
                    $stocktrn->new_qty = $accept_qty;
                    $stocktrn->remarks = $record->remarks . !empty($remark) ? ' ' . $remark : NULL;
                    $stocktrn->qty = $old_stock + $accept_qty;
                    $stocktrn->transaction_date = date('Y-m-d');
                    $stocktrn->transaction_type = $action_type;
                    $saveModel[] = $stocktrn;
                    $save_auto_accept_model[] = $stocktrn;
                }
                if ($save) {

                    foreach ($save_auto_accept_model as $m) {
                        $master[] = $m->save();
                    }
                    if (!in_array(FALSE, $master)) {
                        foreach ($delete_auto_accept_model as $m) {
                            $master[] = $m->delete();
                        }
                    }
                }
            }
            if (!in_array(FALSE, $master)) {
                $transaction->commit();
                $message = true;
            } else {
                foreach ($save_auto_accept_model as $m) {
                    $this->decryptModel($m);
                }
                foreach ($delete_auto_accept_model as $m) {
                    $this->decryptModel($m);
                }
                $transaction->rollback();
                $message = false;
            }
        } catch (UserException $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
        if (!$save) {
            return [$saveModel, $deleteModel];
        } else {
            return $message;
        }
    }

    public function getProductCode() {
        return $this->hasOne(TblGeneralMaster::className(), ['master_code' => 'product_code']);
    }

    public function getUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'from_user_code']);
    }

    public function getOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'from_org_master_code']);
    }

    public function getToOrgMasterCode() {
        return $this->hasOne(TblOrganisationMaster::className(), ['org_master_code' => 'to_org_master_code']);
    }

    public function getToUserCode() {
        return $this->hasOne(User::className(), ['user_code' => 'to_user_code']);
    }

    public function getIntransistStock() {
        $item_code = Yii::$app->general->getforeignkey($this->productCode, 'item_code');
        $tblGeneralMaster = new TblGeneralMaster();
        $product_codes = $tblGeneralMaster->getSimilarProduct($item_code);
        $query = $this->find()
                ->where(['in', 'product_code', $product_codes])
                // ->andWhere(['type' => $this->type])
                ->andWhere(['sr_no' => $this->sr_no])
                ->andWhere(['>', 'qty', 0]);
        return $query->one();
    }

    public function RejectMaterial($action_type, $material, $api_data = NULL, $remark = '', $save = false) {
        $inc = 1;
        $transaction = \Yii::$app->db->beginTransaction();
        $master = [];
        $message = '';
        try {
            foreach ($material as $model) {
                $saveModel = [];
                $deleteModel = [];
                //Material Accept
                $record = new TblMaterialIntransit();
                $record->attributes = $model;
                $accept_qty = (int) $model['qty'];
                $record = TblMaterialIntransit::findOne($model['intransit_code']);
                if (!empty($record)) {
                    $old_qty = $record->qty;
                    $historyModel = new TblMaterialIntransitHistory();
                    if (!empty($record->sr_no) || $accept_qty == $old_qty) {
                        Yii::$app->operation->history($record, $historyModel, 'DELETE');
                        $deleteModel[] = $record;
                    } else {
                        Yii::$app->operation->history($record, $historyModel, 'UPDATE');
                        $record->qty = $old_qty - $accept_qty;
                        $saveModel[] = $record;
                    }
                    $saveModel[] = $historyModel;
                    $stock = new TblMaterialStock();
                    $stock->attributes = $record->attributes;
                    $stock->user_code = $record->to_user_code;
                    $stock->org_master_code = $record->to_org_master_code;
                    $checkstock = $stock->getCurrentStock();
                    $old_stock = 0;
                    if (!empty($checkstock)) {
                        $stock = $checkstock;
                        $stock->invoice_no = $record->invoice_no;
                        $stock->grep_no = $record->grep_no;
                        $stock->dispatch_date = $record->dispatch_date;
                        $stock->remarks = 'Rejected';
                        $old_stock = $stock->qty;
                        $stock->qty += $accept_qty;
                    } else {
                        $stock->material_stock_code = Yii::$app->general->getUniqueKey($inc);
                        $stock->qty = $accept_qty;
                        $inc++;
                    }

                    $saveModel[] = $stock;
                    $stocktrn = new TblMaterialStockTransaction();
                    $stocktrn->material_stock_code = $stock->material_stock_code;
                    $stocktrn->attributes = $record->attributes;
                    $stocktrn->old_qty = $old_stock;
                    $stocktrn->new_qty = $accept_qty;
                    $stocktrn->remarks = 'Rejected';
                    $stocktrn->qty = $old_stock + $accept_qty;
                    $stocktrn->transaction_date = date('Y-m-d');
                    $stocktrn->transaction_type = $action_type;
                    $saveModel[] = $stocktrn;
                }

                //Material Tranffer
                $newStockModel = $stock;

                if (!empty($newStockModel) && $newStockModel->qty > 0) {
                    $old_qty = $newStockModel->qty;
                    $historyModel = new TblMaterialStockHistory();
                    Yii::$app->operation->history($newStockModel, $historyModel, 'UPDATE');
                    $newStockModel->qty = $old_qty - $accept_qty;
                    $newStockModel->remarks = 'Rejected';
                    $saveModel[] = $newStockModel;
                    $saveModel[] = $historyModel;

                    $inTrModel = new TblMaterialIntransit();
                    $inTrModel->intransit_code = Yii::$app->general->getUniqueKey($inc);
                    $inc++;
                    $inTrModel->attributes = $newStockModel->attributes;
                    $inTrModel->attributes = $api_data;
                    $inTrModel->qty = $accept_qty;
                    $inTrModel->from_org_master_code = $record->to_org_master_code;
                    $inTrModel->from_user_code = $record->to_user_code;
                    $inTrModel->to_org_master_code = $record->from_org_master_code;
                    $inTrModel->to_user_code = $record->from_user_code;
                    $inTrModel->type = $newStockModel->type;
                    $saveModel[] = $inTrModel;

                    $stocktrnModel = new TblMaterialStockTransaction();
                    $stocktrnModel->material_stock_code = $newStockModel->material_stock_code;
                    $stocktrnModel->attributes = $inTrModel->attributes;
                    $stocktrnModel->attributes = $newStockModel->attributes;
                    $stocktrnModel->remarks = 'Rejected';
                    $stocktrnModel->old_qty = $old_qty;
                    $stocktrnModel->new_qty = $accept_qty;
                    $stocktrnModel->qty = $old_qty - $accept_qty;
                    $stocktrnModel->transaction_date = date('Y-m-d');
                    $stocktrnModel->transaction_type = 'transferred';
                    $saveModel[] = $stocktrnModel;
                }

                //Material Accept
                $newIntransitModel = $inTrModel;

                if (!empty($newIntransitModel)) {
                    $old_qty = $newIntransitModel->qty;
                    $historyModel = new TblMaterialIntransitHistory();
                    Yii::$app->operation->history($newIntransitModel, $historyModel, 'DELETE');
                    $deleteModel[] = $newIntransitModel;
                    $saveModel[] = $historyModel;

                    $stockagain = new TblMaterialStock();
                    $stockagain->attributes = $newIntransitModel->attributes;
                    $stockagain->user_code = $newIntransitModel->to_user_code;
                    $stockagain->org_master_code = $newIntransitModel->to_org_master_code;
                    $checkstockagain = $stockagain->getCurrentStock();

                    $old_stock = 0;
                    if (!empty($checkstockagain)) {
                        $stockagain = $checkstockagain;
                        $stockagain->invoice_no = $newIntransitModel->invoice_no;
                        $stockagain->grep_no = $newIntransitModel->grep_no;
                        $stockagain->dispatch_date = $newIntransitModel->dispatch_date;
                        $stockagain->remarks = $newIntransitModel->remarks;
                        $old_stock = $stockagain->qty;
                        $stockagain->qty += $accept_qty;
                    } else {
                        $stockagain->material_stock_code = Yii::$app->general->getUniqueKey($inc);
                        $stockagain->qty = $accept_qty;
                        $inc++;
                    }


                    $saveModel[] = $stockagain;
                    $stocktrnagain = new TblMaterialStockTransaction();
                    $stocktrnagain->material_stock_code = $stockagain->material_stock_code;
                    $stocktrnagain->attributes = $newIntransitModel->attributes;
                    $stocktrnagain->old_qty = $old_stock;
                    $stocktrnagain->new_qty = $accept_qty;
                    $stocktrnagain->remarks = 'Rejected';
                    $stocktrnagain->qty = $old_stock + $accept_qty;
                    $stocktrnagain->transaction_date = date('Y-m-d');
                    $stocktrnagain->transaction_type = $action_type;
                    $saveModel[] = $stocktrnagain;
                }
                if ($save) {

                    foreach ($saveModel as $m) {
                        $master[] = $m->save();
                    }
                    if (!in_array(FALSE, $master)) {
                        foreach ($deleteModel as $m) {
                            $master[] = $m->delete();
                        }
                    }
                }
            }
            $childModel = new GeneralModel();
            if (!in_array(FALSE, $master)) {
                $transaction->commit();
                $message = true;
            } else {
                foreach ($saveModel as $m) {
                    $childModel->decryptModel($m);
                }
                foreach ($deleteModel as $m) {
                    $childModel->decryptModel($m);
                }
                $transaction->rollback();
                $message = false;
            }
        } catch (UserException $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => $e->getMessage()]);
            return false;
        } catch (\yii\db\Exception $e) {
            $transaction->rollback();
            Yii::$app->getSession()->setFlash('success', ['type' => 'error',
                'message' => htmlspecialchars($e->errorInfo[2], ENT_QUOTES, 'UTF-8')]);
            return false;
        }
        if (!$save) {
            return [$saveModel, $deleteModel];
        } else {
            return $message;
        }
    }

}
