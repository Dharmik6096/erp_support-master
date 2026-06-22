<?php

namespace app\modules\import;

/**
 * import module definition class
 */
class importData extends \yii\base\Module {

    /**
     * @inheritdoc
     */
    public $controllerNamespace = 'app\modules\import\controllers';

    /**
     * @inheritdoc
     */
    public function init() {
        parent::init();

        // custom initialization code goes here
    }

    public static function getLabels($l) {
        $label = [
//            'dispatch_import' => ['table_name' => 'tbl_dispatch_import', 'fields' => 'invoice_no,party_code,erp_item_code,project_code,serial_no,location,sale_datetime,warranty_period,warranty_till_date', 'default_fields' => ''],
            'material_dispatch_transaction' => ['table_name' => 'tbl_material_dispatch_transaction', 'fields' => 'product_code,sr_no,qty,grep_no,password,employee_code', 'default_fields' => ''],
            'dispatch_detail' => ['table_name' => 'tbl_dispatch_detail', 'fields' => 'product_code,sr_no,password,warranty_month', 'default_fields' => ''],
            'amc_type_detail' => ['table_name' => 'tbl_amc_type_detail', 'fields' => 'product_code,sr_no,password,warranty_month', 'default_fields' => ''],
            'branch_sale_transaction' => ['table_name' => 'tbl_branch_sale_transaction', 'fields' => 'product_code,sr_no,qty,rate,amount', 'default_fields' => ''],
            'material_stock_opening_transaction' => ['table_name' => 'tbl_material_stock_opening_transaction', 'fields' => 'product_code,sr_no,qty,grep_no,password,employee_code', 'default_fields' => ''],
            'material_dispatch_txn' => ['table_name' => 'tbl_material_dispatch_transaction', 'fields' => 'product_code,sr_no,qty,grep_no,password,warranty_month', 'default_fields' => ''],
        ];
        return $label[$l];
    }

}
