<?php
/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

use webvimark\modules\UserManagement\components\GhostHtml;
use yii\web\View;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\Html;

$imageIconPath = $this->theme->getUrl('/assets/img/dashboard/');

$this->title = 'Dashboard';
$this->params['otherUrl'] = [
        [
        'url' => Url::to(['/site/live-tracking']),
        'class' => 'search-toggle',
        'iconClass' => 'fa fa-map-marker font_16',
        'title' => 'Live Tracking'
    ]
];
//BAR Chart
//Installation
$date = date('d-m-Y');
$instCompanies = [];
$instCompanies = array_map(function($a) {
    return $a['company_name'];
}, $installation_data);
$instCount = [10, 20, 30];
$instCount = array_map(function($a) {
    return $a['installation_count'];
}, $installation_data);
$instCount = json_encode($instCount);
//Complaint
$complaintCompanies = [];
$complaintCompanies = array_map(function($a) {
    return $a['company_name'];
}, $complaint_data);
$totalCount = [];
$totalCount = array_map(function($a) {
    return $a['total_count'];
}, $complaint_data);
$totalCount = json_encode($totalCount);
$resolvedCount = [];
$resolvedCount = array_map(function($a) {
    return $a['resolve_count'];
}, $complaint_data);
$resolvedCount = json_encode($resolvedCount);

$processingCount = [];
$processingCount = array_map(function($a) {
    return $a['processing_count'];
}, $complaint_data);
$processingCount = json_encode($processingCount);


$total_count = array_sum(array_map(function($item) {
            return $item['total_count'];
        }, $complaint_data));
$process_count = array_sum(array_map(function($item) {
            return $item['processing_count'];
        }, $complaint_data));
$resolve_count = array_sum(array_map(function($item) {
            return $item['resolve_count'];
        }, $complaint_data));

$complaint_create_count = array_sum(array_map(function($item) {
            return $item['created_count'];
        }, $complaint_spare_count_output));
$complaint_processing_count = array_sum(array_map(function($item) {
            return $item['processing_count'];
        }, $complaint_spare_count_output));
$complaint_resolved_count = array_sum(array_map(function($item) {
            return $item['resolved_count'];
        }, $complaint_spare_count_output));
$complaint_total_count = array_sum(array_map(function($item) {
            return $item['total_count'];
        }, $complaint_spare_count_output));
$complaint_spare_count = array_sum(array_map(function($item) {
            return $item['spare_count'];
        }, $complaint_spare_count_output));

//installation_count
$total_installation = array_sum(array_map(function($item) {
            return $item['total_installation'];
        }, $installation_status_count_output));
$pm_visit = array_sum(array_map(function($item) {
            return $item['pm_visit'];
        }, $installation_status_count_output));
$expense_claimed = array_sum(array_map(function($item) {
            return $item['expense_claimed'];
        }, $installation_status_count_output));
$pcb_consumed = array_sum(array_map(function($item) {
            return $item['pcb_consumed'];
        }, $installation_status_count_output));
//END: BAR Chart
?>

<div class="panel panel-default panel-main">
    <div class="panel-body">
        <div class="row">
            <div class="col-sm-12">
                <div id="installationDetail" class="cont"></div>
            </div>
        </div>
    </div>
</div>
<div class="panel panel-default panel-main">
    <div class="panel-body">
        <div class="row">
            <div class="col-sm-12">
                <div id="complaintDetail" class="cont"></div>
            </div>
        </div>
    </div>
</div>

<div class="panel panel-default panel-main">
    <div class="panel-body">
        <div class="row">
            <div class="col-sm-6 mt15">
                <div class="collection">
                    <div class="tbl-cell">
                        <div id="piecontainer"></div>  
                    </div>
                </div>
            </div> 
        </div>
    </div>
</div>
<div class="panel-default panel-main">
    <div class="panel-body">
        <div class="row">
            <div  class="col-sm-6 pull_left padding-0">
                <div id="chart_container" class="chart-custome-design"></div>
            </div>

            <!--installation count-->
            <div class="col-sm-6 dashboard_backgrounds">

                <div class=" col-sm-3 div_dash_blocks dashboardWidgetDetailPortion">
                    <div class="div_dash_block_content">
                        <p class="dash_block_headers"><?= Yii::t('app', 'Total Installation') ?></p>
                        <p class="dash_block_descriptions"><small>On <?= Yii::$app->controls->view_date($date) ?></small></p>
                        <h4 class="dash_block_values block_value pull-left" id="total_installation"><?= "$total_installation" ?></h4>
                    </div>
                    <div class="div_dash_block_icon">
                        <img class="div_dash_block_icon_img" src="<?= $imageIconPath . 'maintenance_1.png' ?>">
                    </div>
                </div>
                <div class="col-sm-3 div_dash_blocks dashboardWidgetDetailPortion">
                    <div class="div_dash_block_content">
                        <p class="dash_block_headers"><?= Yii::t('app', 'PM Visit') ?></p>
                        <p class="dash_block_descriptions"><small>On <?= Yii::$app->controls->view_date($date) ?></small></p>
                        <h4 class="dash_block_values block_value pull-left" id="pm_visit"><?= "$pm_visit" ?></h4>
                    </div>
                    <div class="div_dash_block_icon">
                        <img class="div_dash_block_icon_img" src="<?= $imageIconPath . 'visitor_1.png' ?>">
                    </div>
                </div>
            </div>

            <div class="col-sm-6 dashboard_backgrounds">
                <div class="div_dash_blocks dashboardWidgetDetailPortion">
                    <div class="div_dash_block_content">
                        <p class="dash_block_headers"><?= Yii::t('app', 'Expense Claimed') ?></p>
                        <p class="dash_block_descriptions"><small>On <?= Yii::$app->controls->view_date($date) ?></small></p>
                        <h4 class="dash_block_values block_value pull-left" id="expense_claimed"><?= "$expense_claimed" ?></h4>
                    </div>
                    <div class="div_dash_block_icon">
                        <img class="div_dash_block_icon_img" src="<?= $imageIconPath . 'give-money_1.png' ?>">
                    </div>
                </div>

                <div class="div_dash_blocks dashboardWidgetDetailPortion">
                    <div class="div_dash_block_content">
                        <p class="dash_block_headers"><?= Yii::t('app', 'PCB Consumed') ?></p>
                        <p class="dash_block_descriptions"><small>On <?= Yii::$app->controls->view_date($date) ?></small></p>
                        <h4 class="dash_block_values block_value pull-left" id="pcb_consumed"><?= "$pcb_consumed" ?></h4>
                    </div>
                    <div class="div_dash_block_icon">
                        <img class="div_dash_block_icon_img" src="<?= $imageIconPath . 'pcb-board_1.png' ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!--pending registration for customer application-->
<!--<div class="col-sm-6 pendingRegistration pull_left">
    <div class="pending">
        <div class="cal-header dashboardWidgetHeaders"><?= Yii::t('app', 'Pending Registration For Customer Application'); ?></div>
        <div class="flt">
            <div id="society-compare" class="pl_0">

                <div class="table-responsive dashboard_tbl h450">
                    <table class="table table-striped table-bordered margin-bottom-0">
                        <thead>
                            <tr>
                                <th><?= Yii::t('app', 'Project') ?></th>
                                <th><?= Yii::t('app', 'Count') ?></th>
                            </tr>
                        </thead>
<?php
if (!empty($output)) {
    foreach ($output as $data) {
        ?>
                                        <tr>
                                            <td><?= $data['project_name'] ?></td>
                                            <td><?= $data['count'] ?></td>
                                        </tr>
        <?php
    }
} else {
    ?>
                                <tr><td colspan="6"><center>No Data Available.</center></td></tr>
<?php }
?>
                    </table>
                </div>

                <div id="PendingRegistration_container" class="cont"></div>
            </div>
        </div>
    </div>
</div>-->

<?php
$script = "
var created = " . $total_count . ";
var processing = " . $process_count . ";
var resolved = " . $resolve_count . ";
var pie_chart = $('#piecontainer');
if (pie_chart.length) {
    Highcharts.chart('piecontainer', {
        chart: {
            plotBackgroundColor: null,
            plotBorderWidth: null,
            plotShadow: false,
            type: 'pie'
        },
        title: {
            text: '" . Yii::t('app', 'Complaint') . "'
        },
        tooltip: {
            pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
        },
        plotOptions: {
            pie: {
                allowPointSelect: true,
                cursor: 'pointer',
                dataLabels: {
                    enabled: true,
                    format: '<b>{point.name}</b>: {point.percentage:.1f} %',
                    style: {
                        color: (Highcharts.theme && Highcharts.theme.contrastTextColor) || 'black'
                    },
                },
                showInLegend: true
            }
        },
        series: [{
            name: 'Brands',
            colorByPoint: true,
            data: [{
                name: '" . Yii::t('app', 'Total') . "',
                y: created
            }, {
                name: '" . Yii::t('app', 'Processing') . "',
                y: processing
            }, {
                name: '" . Yii::t('app', 'Resolved') . "',
                y: resolved
            }]
        }]
    });
}

var a = " . $instCount . ";
var installation = a.map(function (x) { 
    return parseFloat(x, 10); 
});

var bar_chart = $('#installationDetail');
if (bar_chart.length) {      
    Highcharts.chart('installationDetail', {
        chart: {
            zoomType: 'xy'
        },
        title: {
            text: '" . Yii::$app->controls->view_date($date) . ' ' . Yii::t('app', 'Installation') . "'
        },
        xAxis: [{
                categories: " . json_encode($instCompanies) . ",
                crosshair: true
            }],
        yAxis: [{// Primary yAxis
                labels: {
                    format: '{value}',
                    style: {
                        color: Highcharts.getOptions().colors[1]
                    }
                },
                title: {
                    text: '',
                    style: {
                        color: Highcharts.getOptions().colors[1]
                    }
                }
            }, {// Secondary yAxis
                title: {
                    text: '',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                },
                labels: {
                    format: '{value}'
                },
                opposite: false
            }
        ],
        tooltip: {
            shared: true
        },
        legend: {
            layout: 'vertical',
            align: 'left',
            x: 120,
            verticalAlign: 'top',
            y: 100,
            floating: true,
            backgroundColor: (Highcharts.theme && Highcharts.theme.legendBackgroundColor) || '#FFFFFF'
        },
        series: [{
                name: '" . Yii::t('app', 'Installation') . "',
                type: 'column',
                color: '#0da3dd',
                yAxis: 1,
                data: installation,
                tooltip: {
                    valueSuffix: ''
                }

            }]
    });
}



var b = " . $totalCount . ";
var totalCount = b.map(function (x) { 
    return parseFloat(x, 10); 
});

var c = " . $resolvedCount . ";
var resolveCount = c.map(function (x) { 
    return parseFloat(x, 10); 
});

var d = " . $processingCount . ";
var processCount = d.map(function (x) { 
    return parseFloat(x, 10); 
});

var bar_chart = $('#complaintDetail');
if (bar_chart.length) {      
    Highcharts.chart('complaintDetail', {
        chart: {
            zoomType: 'xy'
        },
        title: {
            text: '" . Yii::$app->controls->view_date($date) . ' ' . Yii::t('app', 'Complaint') . "'
        },
        xAxis: [{
                categories: " . json_encode($complaintCompanies) . ",
                crosshair: true
            }],
        yAxis: [{// Primary yAxis
                labels: {
                    format: '{value}',
                    style: {
                        color: Highcharts.getOptions().colors[1]
                    }
                },
                title: {
                    text: '',
                    style: {
                        color: Highcharts.getOptions().colors[1]
                    }
                }
            }, {// Secondary yAxis
                title: {
                    text: '',
                    style: {
                        color: Highcharts.getOptions().colors[0]
                    }
                },
                labels: {
                    format: '{value}'
                },
                opposite: false
            }
        ],
        tooltip: {
            shared: true
        },
        legend: {
            layout: 'vertical',
            align: 'left',
            x: 120,
            verticalAlign: 'top',
            y: 100,
            floating: true,
            backgroundColor: (Highcharts.theme && Highcharts.theme.legendBackgroundColor) || '#FFFFFF'
        },
        series: [{
                name: '" . Yii::t('app', 'Total') . "',
                type: 'column',
                color: '#E3310c',
                yAxis: 1,
                data: totalCount,
                tooltip: {
                    valueSuffix: ''
                }

            },{
                name: '" . Yii::t('app', 'Resolved') . "',
                type: 'column',
                color: '#E43040',
                yAxis: 1,
                data: resolveCount,
                tooltip: {
                    valueSuffix: ''
                }

            },{
                name: '" . Yii::t('app', 'Processing') . "',
                type: 'column',
                color: '#C76118',
                yAxis: 1,
                data: processCount,
                tooltip: {
                    valueSuffix: ''
                }
                }]
    });
}
Highcharts.chart('chart_container', {
    chart: {
      type: 'column',
    },
    title: {
        text: ''
    },
  xAxis: {
    categories: ['Created Complaint', 'Processing Complaint', 'Resolved Complaint', 'Total Complaint', 'Spare Consumption']
  },
  yAxis: {
   title: {
        text: ''
    },
  },
  series: [{
    name: 'Complaint Counts',
    data: [" . $complaint_create_count . ", " . $complaint_processing_count . ", " . $complaint_resolved_count . ", " . $complaint_total_count . ", " . $complaint_spare_count . "],
    color: '#0da3dd'
  }]
});

";
$this->registerJs($script, View::POS_READY, 'complaint-status-chart');
?>