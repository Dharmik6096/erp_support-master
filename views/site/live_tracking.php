<?php
/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */

use yii\helpers\Url;
use yii\web\View;

$this->title = 'Live Tracking';
$this->params['backUrl'] = Url::to(['/site/index']);
?>
<div class="panel panel-default panel-main" id="map_area">
    <?=
    $this->render('live_tracking_map', [
        'currentData' => $currentData,
        'prevData' => $prevData
    ]);
    ?>
</div>
<?php
$script = "
    function setLiveTracking(){
        $.ajax({
            type: 'get',
            url: '" . Url::to(['/site/live-tracking']) . "',    
            data: {'ajax' : 'success'},
            success: function(data) {
                $('#map_area').html(data);
            }
        });
    }
    setInterval(function(){
        setLiveTracking() // this will run after every 5 minutes
    }, 300000);
";
//$this->registerJs($script, View::POS_READY, 'live_tracking');
?>
