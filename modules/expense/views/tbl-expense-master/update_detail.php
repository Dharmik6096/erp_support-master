<?php

use yii\helpers\Html;
use yii\bootstrap\ActiveForm;
use yii\helpers\Url;
use app\modules\organisation\models\TblLocations;
use yii\web\View;
use yii\web\JsExpression;
use zainiafzan\widget\Dropzone;
use app\modules\usermanagement\components\GhostHtml;
use app\modules\usermanagement\models\User;

$this->title = Yii::t('app', 'Expense Summary');
$this->params['backUrl'] = Url::to($backUrl);
$script = "";
?>
<div class="panel panel-default panel-main">
    <div class="panel-body">
        <div class="row">
            <div class="block-title mb0">
                <h1><?= $this->title ?></h1>
            </div>
        </div>
        <div class="col-sm-12 mt15 padding-left-0 padding-right-0">
            <div class="grid-search large-search hidden-print">
                <?php echo $this->render('_search', ['model' => $searchModel]); ?>
            </div>
        </div>
        <div class="col-sm-12 mt15 padding-left-0 padding-right-0">
            <div class="grid-search mt15 large-search hidden-print">
                <?php echo $this->render('_summary', ['searchModel' => $searchModel, 'dataProvider' => $summaryDataProvider]); ?>
            </div>
        </div>
        <div class="col-sm-12 mt15 padding-left-0 padding-right-0 overflow-auto">
            <?php
            $expense_data = $dataProvider->getModels();
            $colspan = 17;
            if (!($has_expense_for_data)) {
                echo "<b><p class='text-center text-danger mt22'>" . 'Expense For Data Not Available.' . "</p></b>";
            }
            ?>
            <table class="table table_inline_form border_collapse table-hover table-padding table-noborder table-vcenter form-group-mb0 checkbox-ml10">
                <thead>
                    <tr>
                        <th rowspan="2" class="center-text"><?= Html::checkbox('checkall', false, ['id' => 'checkAll']) ?></th>
                        <th rowspan="2" class="center-text"><?= Yii::t('app', 'Expense Master') ?></th>
                        <th colspan="<?= $colspan ?>" class="center-text"><?= Yii::t('app', 'Expense Details') ?></th>
                        <th rowspan="2" class="center-text"><?= Yii::t('app', 'Actions') ?></th>
                    </tr>
                    <tr>
                        <th><?= $detailModel->getAttributeLabel('expense_type') ?></th>
                        <th><?= $detailModel->getAttributeLabel('expense_sub_type') ?></th>
                        <th><?= $detailModel->getAttributeLabel('value1') ?></th>
                        <th><?= $detailModel->getAttributeLabel('value2') ?></th>
                        <th><?= $detailModel->getAttributeLabel('value3') ?></th>
                        <th><?= $detailModel->getAttributeLabel('value4') ?></th>
                        <th><?= $detailModel->getAttributeLabel('expense_date') ?></th>
                        <th><?= $detailModel->getAttributeLabel('actual_km') ?></th>
                        <th><?= $detailModel->getAttributeLabel('taxable_amount') ?></th>
                        <th><?= $detailModel->getAttributeLabel('cgst_amount') ?></th>
                        <th><?= $detailModel->getAttributeLabel('sgst_amount') ?></th>
                        <th><?= $detailModel->getAttributeLabel('igst_amount') ?></th>
                        <th><?= $detailModel->getAttributeLabel('amount') ?></th>
                        <th><?= $detailModel->getAttributeLabel('remarks') ?></th>
                        <th><?= $detailModel->getAttributeLabel('narration') ?></th>
                        <th><?= $detailModel->getAttributeLabel('attachment') ?></th>
                        <th><?= $detailModel->getAttributeLabel('reviewed_&_approved') ?></th>
                        <!--<th><?= $detailModel->getAttributeLabel('reviewed_remarks') ?></th>-->
                        <!-- <th><?= $detailModel->getAttributeLabel('approved') ?></th> -->
                        <!--<th><?= $detailModel->getAttributeLabel('approved_remarks') ?></th>-->
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $permission = false;
                    $userApprovePermission = User::canRoute('/expense/tbl-expense-master/approve-expense');
                    $userReviewPermission = User::canRoute('/expense/tbl-expense-master/review-expense');
                    foreach ($expense_data as $expenseRecord) {
                        $setId = ''; // use for check any value of review or approve amount os 0 or not: Hardik.
                        $status = Yii::$app->general->getforeignkey($expenseRecord->leaveStatus, 'field_value');
                        $expDetailRecords = $expenseRecord->expenseDetails;
                        $count = count($expDetailRecords);
                        $masterRecord = '<span class="disp_title">' . $expenseRecord->getAttributeLabel("expense_datetime") . ": " . '</span><span class="disp_detail">' . Yii::$app->controls->view_date($expenseRecord->expense_datetime) . '</span>';
                        $masterRecord .= '<br/><span class="disp_title">' . $expenseRecord->getAttributeLabel("from_date") . ": " . '</span><span class="disp_detail">' . Yii::$app->controls->view_date($expenseRecord->from_date) . '</span>';
                        $masterRecord .= '<br/><span class="disp_title">' . $expenseRecord->getAttributeLabel("to_date") . ": " . '</span><span class="disp_detail">' . Yii::$app->controls->view_date($expenseRecord->to_date) . '</span>';
                        $masterRecord .= '<br/><span class="disp_title">' . $expenseRecord->getAttributeLabel("remarks") . ": " . '</span><span class="disp_detail">' . $expenseRecord->remarks . '</span>';
                        $masterRecord .= '<br/><span class="disp_title">' . $expenseRecord->getAttributeLabel("status") . ": " . '</span><span class="disp_detail">' . $status . '</span>';
//                        $masterRecord .= '<br/><span class="disp_title">' . $expenseRecord->getAttributeLabel("user_code") . ": " . '</span><span class="disp_detail">' . Yii::$app->general->getforeignkey($expenseRecord->userCode, 'name') . '</span>';

                        $actionContent = '<p class="mb0">' . Html::hiddenInput('expense_master[' . $expenseRecord->expense_master_code . '][expense_master_code]', $expenseRecord->expense_master_code, ['id' => 'expense_master_code_' . $expenseRecord->expense_master_code]) . '</p>';
                        $displayContent = '<p class="mb0">' . Html::hiddenInput('expense_master[' . $expenseRecord->expense_master_code . '][expense_master_code]', $expenseRecord->expense_master_code, ['id' => 'expense_master_code_' . $expenseRecord->expense_master_code]) . '</p>';
                        if (!in_array(strtolower($status), ['approved', 'rejected']) && ($userApprovePermission || $userReviewPermission) && $has_expense_for_data) {
                            $actionContent .= Html::textInput('expense_master[' . $expenseRecord->expense_master_code . '][remarks]', $expenseRecord->remarks, ['id' => 'remarks_' . $expenseRecord->expense_master_code, 'class' => 'form-control', 'placeholder' => Yii::t('app', 'Remarks')]);
                            $displayContent .= '<span class="disp_title"></span><span class="disp_detail">' . $expenseRecord->remarks . '</span>';
                            if ($userApprovePermission && $userHirarchyLevel['isLastLevel'] == 1) {
                                $setId = 'approved_amount_';
                                $actionContent .= GhostHtml::a_alert('<i class="fa fa-check"></i>', ['/expense/tbl-expense-master/approve-expense'], ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary update_expense ml15 mt6 pull-center ' . $setId, 'title' => Yii::t('app', 'Approve'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Approve'), 'data-val' => $expenseRecord->expense_master_code, 'data-user_code' => $expenseRecord->userCode['user_code'], 'data-level' => $userHirarchyLevel['mainUserLevel'], 'data-status_code' => Yii::$app->general->getGeneralMasterCode('leave_status', 'Approved'), 'data-status_value' => 'Approved', 'data-input_id' => $setId]);
                                $permission = true;
                            } else if ($userReviewPermission) {
                                $setId = 'reviewed_amount_';
                                $actionContent .= GhostHtml::a_alert('<i class="fa fa-eye"></i>', ['/expense/tbl-expense-master/review-expense'], ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary update_expense ml15 mt6 pull-center ' . $setId, 'title' => Yii::t('app', 'Review'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Review'), 'data-val' => $expenseRecord->expense_master_code, 'data-user_code' => $expenseRecord->userCode['user_code'], 'data-level' => $userHirarchyLevel['mainUserLevel'], 'data-status_code' => Yii::$app->general->getGeneralMasterCode('leave_status', 'Reviewed'), 'data-status_value' => 'Reviewed', 'data-input_id' => $setId]);
                                $permission = true;
                            }
                            if ($permission) {
                                $actionContent .= GhostHtml::a_alert('<i class="fa fa-ban"></i>', ['/expense/tbl-expense-master/update-expense'], ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary update_expense ml15 mt6 pull-center ' . $setId, 'title' => Yii::t('app', 'Reject'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Reject'), 'data-val' => $expenseRecord->expense_master_code, 'data-user_code' => $expenseRecord->userCode['user_code'], 'data-level' => $userHirarchyLevel['mainUserLevel'], 'data-status_code' => Yii::$app->general->getGeneralMasterCode('leave_status', 'Rejected'), 'data-status_value' => 'Rejected', 'data-input_id' => $setId]);
                            }
                        } else {
                            $actionContent .= $expenseRecord->remarks;
                        }
                        $disp_attach_icon = $status == 'Pending' && $userReviewPermission ? true : false;
                        $disab_review = $status == 'Pending' && $userReviewPermission ? false : true;
                        $disab_approve = $status == 'Reviewed' && $userApprovePermission ? false : true;
                        $exp_remarks = $status == 'Approved' ? false : true;
                        if ($status == 'Pending') {
                            $disab_approve = $status == 'Pending' && $userApprovePermission ? false : true;
                        }

                        if ($count > 0) {
                            $i = 0;
                            $j = 0;
                            ?>
                            <?php
                            foreach ($expDetailRecords as $expDetailRecord) {
                                $expenceSeation = $j == 0 ? ' expense_section ' : '';
                                $j++;
                                ?>
                                <tr class="expense_<?= $expDetailRecord->expense_master_code . ' ' . $expenceSeation ?>">
                                    <?php if ($i == 0) { ?>
                                        <td rowspan="<?= $count ?>"><?= Html::checkbox('expense_detail_view[' . $expDetailRecord->expense_master_code . ']', false, ['class' => 'expense_detail_view_records', 'value' => $expDetailRecord->expense_master_code]) ?></td>
                                        <td rowspan="<?= $count ?>"><?= $masterRecord ?></td>
                                    <?php } ?>
                                    <td>
                                        <?php
                                        echo Yii::$app->general->getforeignkey($expDetailRecord->expenseType, 'field_value');
                                        echo Html::hiddenInput('expense_detail[' . $expDetailRecord->expense_detail_code . '][expense_detail_code]', $expDetailRecord->expense_detail_code, ['id' => 'expense_detail_code_' . $expDetailRecord->expense_detail_code]);
                                        ?>
                                    </td>
                                    <td><?= Yii::$app->general->getforeignkey($expDetailRecord->subExpenseType, 'field_value'); ?></td>
                                    <td><?= $expDetailRecord->value1 ?></td>
                                    <td><?= $expDetailRecord->value2 ?></td>
                                    <td><?= $expDetailRecord->value3 ?></td>
                                    <td><?= $expDetailRecord->value4 ?></td>
                                    <td><?= Yii::$app->controls->view_date($expDetailRecord->expense_date) ?></td>
                                    <td>
                                        <?php if (Yii::$app->general->getforeignkey($expDetailRecord->expenseType, 'field_value') == 'Travell') { ?>
                                            <?php
                                            $enabKm = !$disab_review || !$disab_approve ? false : true;
                                            echo Html::textInput('expense_detail[' . $expDetailRecord->expense_detail_code . '][actual_km]', $expDetailRecord->actual_km, ['id' => 'actual_km_' . $expDetailRecord->expense_detail_code, 'data-val' => $expDetailRecord->expense_detail_code, 'class' => 'form-control number_input km_update', 'placeholder' => Yii::t('app', 'Actual Km'), 'disabled' => $enabKm]);
                                            $km_class = !empty($expDetailRecord->actual_km) ? '' : 'disabled_div';
                                            $km_class .= !$disab_review || !$disab_approve ? '  ' : ' disabled_div ';
                                            echo GhostHtml::a_alert('<i class="fa fa-pencil"></i>', ['/expense/tbl-expense-master/update-expense-km'], ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary update_expense_km update_' . $expDetailRecord->expense_detail_code . ' ml15 mt6 pull-center ' . $km_class, 'title' => Yii::t('app', 'Update'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-original-title' => Yii::t('app', 'Update'), 'data-val' => $expDetailRecord->expense_detail_code])
                                            ?>
                                        <?php } ?>
                                    </td>
                                    <td><?= $expDetailRecord->taxable_amount ?></td>
                                    <td><?= $expDetailRecord->cgst_amount ?></td>
                                    <td><?= $expDetailRecord->sgst_amount ?></td>
                                    <td><?= $expDetailRecord->igst_amount ?></td>
                                    <td><?= $expDetailRecord->amount ?></td>
                                    <td><?= $expDetailRecord->remarks ?></td>
                                    <td><?= $expDetailRecord->narration ?></td>
                                    <td class="text-center">
                                        <?= Yii::$app->general->getAttachment($expDetailRecord->tableSchema->name, $expDetailRecord->expense_detail_code, TRUE, false, NULL, TRUE) ?>
                                        <?php
                                        if ($disp_attach_icon) {
                                            $script = "Dropzone.autoDiscover = false;";
                                            ?>
                                            <p class="mb0 mt15 text-center"><?= Html::a('<i class="fa fa-paperclip"></i>', 'javascript:void(0)', ['class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-primary upload_file pull-center', 'title' => Yii::t('app', 'Attachment'), 'data-original-title' => Yii::t('app', 'Attachment'), 'data-toggle' => 'tooltip', 'data-placement' => 'top', 'data-val' => $expenseRecord->expense_master_code, 'data-expense_detail_code' => $expDetailRecord->expense_detail_code]) ?></p>
                                        <?php } ?>
                                        <div class="modal modal-default fade" id="importModal_<?= $expDetailRecord->expense_detail_code ?>" role="dialog">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <button type="button" class="close close-import" data-dismiss="modal">&times;</button>
                                                        <h4 class="modal-title"><?php echo Yii::t('app', 'Attach File'); ?></h4>
                                                    </div>
                                                    <div class="modal-body import_area dropzone_height_130">
                                                        <?=
                                                        Dropzone::widget([
                                                            'id' => 'mainDrop' . $expDetailRecord->expense_detail_code,
                                                            'options' => [
                                                                'acceptedMimeTypes' => ".jpg, .png, .jpeg",
                                                                'url' => Url::to(['save-attachement']),
                                                                'addRemoveLinks' => true,
                                                                'autoDiscover' => false,
                                                                'maxFiles' => 1,
                                                            ],
                                                            'clientEvents' => [
                                                                'success' => "function( file, response ){
                                                                var data=$.parseJSON(response); 
                                                                if(data.status=='success'){
                                                                    $('#file_name_" . $expDetailRecord->expense_detail_code . "').val(data.msg);
                                                                } else {
                                                                    bootbox.alert('<div class=\'row\'><div class=\'col-sm-12\'><div class=\'bg-info\'><i class=\'fa fa-info\'></i></div><span>'+data.msg+'</span></div></div>');                                              
                                                                }
                                                            }",
                                                                'removedfile' => "function(file){
                                                                $('#file_name_" . $expDetailRecord->expense_detail_code . "').val('');
                                                            }",
                                                                'sending' => "function(file, xhr, formData){formData.append('" . Yii::$app->request->csrfParam . "','" . Yii::$app->request->getCsrfToken() . "')}"
                                                            ]
                                                        ]);
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <?php
                                        $actionButtonFlag = 0;
                                        for ($l = 1; $l <= $userHirarchyLevel['mainUserLevel']; $l++) {
                                            if ($status != "Approved") {
                                                if ($l == $userHirarchyLevel['maxHirarchyLevel']) {
                                                    if ($expDetailRecord->approved_amount == null) {
                                                        $disab_approve = false;
                                                    }
                                                    ?>
                                                    <?= Yii::t('app', 'Approve') ?>
                                                    <?= Html::textInput('expense_detail[' . $expDetailRecord->expense_detail_code . '][approved_amount]', $expDetailRecord->approved_amount, ['id' => 'approved_amount_' . $expDetailRecord->expense_detail_code, 'class' => 'form-control number_input', 'placeholder' => Yii::t('app', 'Amount'), 'disabled' => $disab_approve]) ?>
                                                    <?= Html::textInput('expense_detail[' . $expDetailRecord->expense_detail_code . '][approved_remarks]', $expDetailRecord->approved_remarks, ['id' => 'approved_remarks_' . $expDetailRecord->expense_detail_code, 'class' => 'form-control', 'placeholder' => Yii::t('app', 'Remarks'), 'disabled' => $disab_approve]) ?>
                                                    <?php
                                                } else {
                                                    if ($userHirarchyLevel['mainUserLevel'] == $l) {
                                                        if ($expenseApprovalDetail->getAmount($expDetailRecord->expense_detail_code, $l) == null) {
                                                            $disab_review = false;
                                                            ?>
                                                            <?= Yii::t('app', 'Review'); ?>
                                                            <?= Html::textInput('expense_detail[' . $expDetailRecord->expense_detail_code . '][reviewed_amount]', $expenseApprovalDetail->getAmount($expDetailRecord->expense_detail_code, $l), ['id' => 'reviewed_amount_' . $expDetailRecord->expense_detail_code, 'class' => 'form-control number_input', 'placeholder' => Yii::t('app', 'Amount'), 'disabled' => $disab_review]); ?>
                                                            <?= Html::textInput('expense_detail[' . $expDetailRecord->expense_detail_code . '][reviewed_remarks]', $expenseApprovalDetail->getRemarks($expDetailRecord->expense_detail_code, $l), ['id' => 'reviewed_remarks_' . $expDetailRecord->expense_detail_code, 'class' => 'form-control', 'placeholder' => Yii::t('app', 'Remarks'), 'disabled' => $disab_review]); ?>
                                                            <?= Html::hiddenInput('expense_detail[' . $expDetailRecord->expense_detail_code . '][file_name]', '', ['id' => 'file_name_' . $expDetailRecord->expense_detail_code, 'class' => 'form-control file_name', 'placeholder' => Yii::t('app', 'File Name'), 'disabled' => $disab_review]); ?>
                                                            <?php
                                                        } else {
                                                            $actionButtonFlag = 1;
                                                            ?>
                                                            <div class="expense_border">
                                                                <?php
                                                                $amount = $expenseApprovalDetail->getAmount($expDetailRecord->expense_detail_code, $l);
                                                                if ($amount != null) {
                                                                    ?>
                                                                    <span class="disp_title"></span><span class="disp_detail"><?= $amount ?></span>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <span class="disp_title"></span><span class="disp_detail expense_text_color"><?= "Review Not Done" ?></span>
                                                                    <?php
                                                                }
                                                                ?>
                                                                <?php
                                                                $remark = $expenseApprovalDetail->getRemarks($expDetailRecord->expense_detail_code, $l);
                                                                if ($remark != null) {
                                                                    ?>
                                                                    <span class="disp_title"> # </span><span class="disp_detail"><?= $remark ?></span>
                                                                    <?php
                                                                }
                                                                ?>
                                                                <?php
                                                                $review_by = $expenseApprovalDetail->getReviewedBy($expDetailRecord->expense_detail_code, $l);
                                                                if ($review_by != null) {
                                                                    ?>
                                                                    <span class="disp_title">by</span><span class="disp_detail">
                                                                        <?= $review_by ?>
                                                                    </span>      
                                                                    <?php
                                                                }
                                                                ?>
                                                            </div>
                                                            <?php
                                                        }
                                                        ?>
                                                        <?php
                                                    } else {
                                                        ?>
                                                        <div class="expense_border">
                                                            <?php
                                                            $amount = $expenseApprovalDetail->getAmount($expDetailRecord->expense_detail_code, $l);
                                                            if ($amount != null) {
                                                                ?>
                                                                <span class="disp_title"></span><span class="disp_detail"><?= $amount ?></span>
                                                                <?php
                                                            } else {
                                                                ?>
                                                                <span class="disp_title"></span><span class="disp_detail expense_text_color"><?= "Review Not Done" ?></span>
                                                                <?php
                                                            }
                                                            ?>
                                                            <?php
                                                            $remark = $expenseApprovalDetail->getRemarks($expDetailRecord->expense_detail_code, $l);
                                                            if ($remark != null) {
                                                                ?>
                                                                <span class="disp_title"> # </span><span class="disp_detail"><?= $remark ?></span>
                                                                <?php
                                                            }
                                                            ?>
                                                            <?php
                                                            $review_by = $expenseApprovalDetail->getReviewedBy($expDetailRecord->expense_detail_code, $l);
                                                            if ($review_by != null) {
                                                                ?>
                                                                <span class="disp_title">by</span><span class="disp_detail">
                                                                    <?= $review_by ?>
                                                                </span>      
                                                                <?php
                                                            }
                                                            ?>
                                                        </div>
                                                        <?php
                                                    }
                                                }
                                            } else {
                                                ?>
                                                <div class="expense_border">
                                                    <?php
                                                    $amount = $expenseApprovalDetail->getAmount($expDetailRecord->expense_detail_code, $l);
                                                    if ($amount != null) {
                                                        ?>
                                                        <span class="disp_title"></span><span class="disp_detail"><?= $amount ?></span>
                                                        <?php
                                                    } else {
                                                        ?>
                                                        <span class="disp_title"></span><span class="disp_detail expense_text_color"><?= "Review Not Done" ?></span>
                                                        <?php
                                                    }
                                                    ?>
                                                    <?php
                                                    $remark = $expenseApprovalDetail->getRemarks($expDetailRecord->expense_detail_code, $l);
                                                    if ($remark != null) {
                                                        ?>
                                                        <span class="disp_title"> # </span><span class="disp_detail"><?= $remark ?></span>
                                                        <?php
                                                    }
                                                    ?>
                                                    <?php
                                                    $review_by = $expenseApprovalDetail->getReviewedBy($expDetailRecord->expense_detail_code, $l);
                                                    if ($review_by != null) {
                                                        ?>
                                                        <span class="disp_title">by</span><span class="disp_detail">
                                                            <?= $review_by ?>
                                                        </span>      
                                                        <?php
                                                    }
                                                    ?>
                                                </div>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </td>
                                    <?php
                                    if ($i == 0) {
                                        if ($actionButtonFlag == 1) {
                                            ?>
                                            <td rowspan="<?= $count ?>" class="center-text"><?= $displayContent ?></td>
                                            <?php
                                        } else {
                                            ?>
                                            <td rowspan="<?= $count ?>" class="center-text"><?= $actionContent ?></td>
                                            <?php
                                        }
                                    }
                                    ?>
                                </tr>
                                <?php
                                $i++;
                            }
                            ?>

                            <?php
                        } else {
                            ?>
                            <tr class="master_record">
                                <td rowspan="<?= $count + 1 ?>"><?= Html::checkbox('expense_detail_view[' . $expenseRecord->expense_master_code . ']', false, ['class' => 'expense_detail_view_records', 'value' => $expenseRecord->expense_master_code]) ?></td>
                                <td rowspan="<?= $count + 1 ?>"><?= $masterRecord ?></td>
                                <td colspan="<?= $colspan ?>" class="center-text"><?= Yii::t('app', 'No Data Available.') ?></td>
                                <td rowspan="<?= $count + 1 ?>"><?= $actionContent ?></td>
                            </tr>
                            <?php
                        }
                    }
                    ?>
                </tbody>
            </table>
        </div>


        <div class="col-sm-12 mt15 padding-left-0 padding-right-0">
            <div class="grid-search mt15 large-search hidden-print">
                <div id="expense_for_details"></div>
            </div>
        </div>
    </div>
</div>

<?php
$script .= "
    $(document).on('click','.update_expense',function(e){
        $('div.help-block').remove();
        var expense_master_code = $(this).attr('data-val');
        var expense_master_status = $(this).attr('data-status_code');
        var user_code = $(this).attr('data-user_code');
        var level = $(this).attr('data-level');
//        console.log(expense_master_code);
//        console.log(expense_master_status);
        var expense_records = $('.expense_'+expense_master_code+' input').serialize();
//        console.log(expense_records);
        var expenseInputId = $(this).attr('data-input_id');
        var hasZeroAmt = false;
        var alertMessage = '';
        $('.expense_'+expense_master_code+' input[id*=\''+expenseInputId+'\']').each(function( index ) {
            var expAmount = $(this).val();
            expAmount = parseFloat(expAmount);
            if(isNaN(expAmount) || expAmount == '') {
                expAmount = 0;
            }
            if(expAmount <= 0) {
                hasZeroAmt = true;
            }
        });
        var statusType = $(this).attr('data-status_value');
        if(hasZeroAmt == true || statusType.toLowerCase() == 'rejected') {
            if(statusType.toLowerCase() == 'approved') {
                alertMessage = '" . Yii::t('app', 'Are you sure you want to Approve zero Amount.') . "';
            } else if (statusType.toLowerCase() == 'reviewed'){
                alertMessage = '" . Yii::t('app', 'Are you sure you want to Review zero Amount.') . "';
            } else {
                alertMessage = '" . Yii::t('app', 'Are you sure you want to Reject Expense.') . "';
            }
            bootbox.confirm({
                message: '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+alertMessage+'</div></div>',
                buttons: {
                    'cancel': {
                        label: 'No',
                        className: 'btn-danger disp_none'
                    },
                    'confirm': {
                        label: 'Yes',
                        className: 'btn-primary'
                     }
                 },
                callback: function(result) {
                    if(result) {
                        $('#loadercontent').show();
                        $('#pageloader').show();
                        updateExpense(expense_records, expense_master_status, user_code, level);
                    }
                }
             });
        } else {
            $('#loadercontent').show();
            $('#pageloader').show();
            updateExpense(expense_records, expense_master_status, user_code, level);
        }
//        updateExpense(expense_records, expense_master_status, user_code, level);
    });
    

    function updateExpense(expense_records, expense_master_status, user_code, level){
        $.ajax({
            type: 'post',
            url: '" . Url::to(['update-expense']) . "',
            data:{'expense_records':expense_records,'expense_master_status':expense_master_status,'user_code':user_code,'level':level},
            success: function(data) {
                if(data.status == 'success'){
//                        $(this).parent('tr').remove();
//                    bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+data.message+'</div></div>');
                bootbox.confirm({
                message: '<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+data.message+'</div></div>',
                buttons: {
                    'cancel': {
                        label: 'Cancel',
                        className: 'btn-danger disp_none'
                    },
                    'confirm': {
                        label: 'OK',
                        className: 'btn-primary'
                     }
                 },
                callback: function(result) {
                      window.location.reload();
                  
                }
             });

                } else {
                    $('div.help-block').remove();
                    var errors = data.error;
                    $.each(errors.detail_model_error, function(key, val) {
                        $.each(val, function(k, v) {
                            $('#'+k+'_'+key).after('<div class=\'help-block\'>'+v[0]+'</div>');
                            $('#'+k+'_'+key).closest('.form-group').addClass('error');
                        });
                    });
                }
                $('#loadercontent').hide();
                $('#pageloader').hide();
            },    
            error: function(data) {    
                $('#loadercontent').hide();
                $('#pageloader').hide();
            }
        });
    }


    $(document).on('click','#checkAll',function(e){
        if($(this).is(':checked')){
            $('.expense_detail_view_records').not('.checked').prop('checked', true);
        }else{
            $('.expense_detail_view_records').not('.checked').prop('checked', false);
        }
    });
    
    $(document).on('click','.expense_detail_view_records, #checkAll',function(e){
        var expense_detail_view_record = [];
        $.each($('.expense_detail_view_records'), function(){
            if($(this).is(':checked')){
                expense_detail_view_record.push($(this).val());
            }
        });
        
        $.ajax({
            type: 'post',
            url: '" . Url::to(['get-expense-details']) . "',
            data:{'expense_detail_view_record':expense_detail_view_record},
            success: function(data) {
                $('#expense_for_details').html(data);
                $('#loadercontent').hide();
                $('#pageloader').hide();
            },    
            error: function(data) {    
                $('#loadercontent').hide();
                $('#pageloader').hide();
            }
        });
    });
    

    $(document).on('click','.upload_file',function(e){
        var detail_id = $(this).attr('data-expense_detail_code');
        $('#importModal_'+detail_id).modal('toggle');
    });
    $(document).on('click','.update_expense_km',function(e){
        $('div.help-block').remove();
        var expense_detail_code = $(this).attr('data-val');
         var actual_km = $('#actual_km_'+expense_detail_code).val();
         console.log(actual_km);
        $('#loadercontent').show();
        $('#pageloader').show();
        $.ajax({
            type: 'post',
            url: '" . Url::to(['update-expense-km']) . "',
            data:{'expense_detail_code':expense_detail_code,'actual_km':actual_km},
            success: function(data) {
                if(data.status == 'success'){
                    bootbox.alert('<div class=\'row\'><div class=\'col-sm-2\'><i class=\'fa fa-3x fa-info-circle text-primary\'></i></div><div class=\'col-sm-10 padding-left-0\'>'+data.message+'</div></div>');
                } else {
                    $('div.help-block').remove();
                    var errors = data.error;
                    $.each(errors.detail_model_error, function(key, val) {
                        $.each(val, function(k, v) {
                            $('#'+k+'_'+key).after('<div class=\'help-block\'>'+v[0]+'</div>');
                            $('#'+k+'_'+key).closest('.form-group').addClass('error');
                        });
                    });
                }
                $('#loadercontent').hide();
                $('#pageloader').hide();
            },    
            error: function(data) {    
                $('#loadercontent').hide();
                $('#pageloader').hide();
            }
        });
    });
    
    $(document).on('blur','.km_update',function(e){
        var kmValue = $(this).val();
        var detailId = $(this).attr('data-val');
        $('.update_'+detailId).addClass('disabled_div');
        if(kmValue != '') {
            $('.update_'+detailId).removeClass('disabled_div');
        }
    });
";
$this->registerJs($script, View::POS_END, 'edit-trip-detail-form');
?>