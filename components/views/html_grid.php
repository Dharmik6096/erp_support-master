<?php

use webvimark\modules\UserManagement\components\GhostHtml;
?>
<div class="col-sm-12">
    <span class="pull-right">
        <?php
        $hasActions = !empty($actions) ? 'Yes' : 'No';
        $options = ['title' => Yii::t('app', 'Export'), 'data-target' => '#panel1', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success exportToExcel', 'data-tableId' => 'exportTable', 'data-extension' => 'xlsx', 'data-jsonData' => json_encode($displayData), 'data-fileName' => $exportExcelName, 'data-hasActions' => $hasActions, 'title' => Yii::t('app', 'Export to Excel')];
        echo GhostHtml::a_alert('<i class="fa fa-file-excel-o"></i>', ['#'], $options)
        ?>
        <?php
//        $options = ['title' => Yii::t('app', 'Export'), 'data-target' => '#panel1', 'class' => 'btn btn-effect-ripple btn-fab btn-fab-xs btn-success exportToExcel', 'data-tableId' => 'exportTable', 'data-extension' => 'csv', 'data-data-fileName' => $exportExcelName, 'title' => Yii::t('app', 'Export to CSV')];
//        echo GhostHtml::a_alert('<i class="fa fa-file"></i>', ['#'], $options)
        ?>
    </span>
</div>
<div class="clearfix"></div>
<div class="overflow_x_auto">

    <table id="exportTable" class="removeWhiteSpaceRemove table table-bordered table-striped kv-grid-table allowAllData  table-hover kv-table-wrap">
        <thead>
            <tr>
                <?php
                if ($serialColumn) {
                    echo "<th class='kv-align-center kv-align-top'> # </th>";
                }
                foreach ($displayData[0] as $att => $value) {
                    echo "<th> " . $model->getAttributeLabel($att) . " </th>";
                }
                if (!empty($actions)) {
                    echo "<th class='kv-align-center kv-align-top'> " . Yii::t('app', 'Actions') . " </th>";
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            foreach ($displayData as $att => $value) {
                echo "<tr>";
                if ($serialColumn) {
                    echo "<td class='kv-align-center kv-align-top'>" . $i . "</td>";
                }
                foreach ($displayData[0] as $k => $v) {
                    echo "<td>" . $value[$k] . "</td>";
                }
                if (!empty($actions)) {
                    echo "<td>";
                    foreach ($actions as $action) {
                        $url_data = !empty($action['url_data']) ? $action['url_data'] : [];
                        $url_option = [];
                        $url_option[] = $url_data['url'];
                        if (!empty($url_data['params'])) {
                            foreach ($url_data['params'] as $param) {
                                $url_option[$param] = !empty($value[$param]) ? $value[$param] : (!empty($model->{$param}) ? $model->{$param} : '');
                            }
                        }
                        $iconClass = $action['iconClass'];
                        echo GhostHtml::a('<i class="' . $iconClass . '"></i>', $url_option, []);
                    }
                    echo "</td>";
                }
                echo "</tr>";

                $i++;
            }
            ?>

        </tbody>
    </table>
</div>