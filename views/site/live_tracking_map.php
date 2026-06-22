<?php
/*
 * To change this template, choose Tools | Templates
 * and open the template in the editor.
 */
$this->title = 'Live Tracking';

use yii\web\View;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use yii\helpers\Html;

//Google Map parsing // change google map to leaflet map
$infoArray = [];
$latLongArray = [];
if (!empty($currentData)) {
    foreach ($currentData as $data) {
        $infoWindow = [];
        $info = '<div class=\"map_info_content\">';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">User Name:</span> ' . Yii::$app->general->getforeignkey($data->userCode, 'name') . '</p>';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">Battery Info.:</span> ' . $data->battery_info . '</p>';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">Signal Strength:</span> ' . $data->signal_strength . '</p>';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">Datetime:</span> ' . Yii::$app->controls->view_date_time($data->time) . '</p>';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">Status:</span> Online</p>';
        $info .= '</div>';
        $infoWindow[] = $info;
        $infoArray[] = $infoWindow;
        if (!empty($data->lat_long)) {
            $array = [];
            $latLong = explode(',', $data->lat_long);
            $array[] = $info; //Yii::$app->general->getmultiforeignkey($data->travelCode, ['userCode'], 'name');
            $array[] = !empty($latLong[0]) ? (float) $latLong[0] : 0;
            $array[] = !empty($latLong[1]) ? (float) $latLong[1] : 0;
            $latLongArray[] = $array;
        }
    }
}

if (!empty($prevData)) {
    foreach ($prevData as $data) {
        $infoWindow = [];
        $info = '<div class=\"map_info_content\">';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">User Name:</span> ' . Yii::$app->general->getforeignkey($data->userCode, 'name') . '</p>';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">Battery Info.:</span> ' . $data->battery_info . '</p>';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">Signal Strength:</span> ' . $data->signal_strength . '</p>';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">Datetime:</span> ' . Yii::$app->controls->view_date_time($data->time) . '</p>';
        $info .= '<p class=\"map_marker_content\"><span class=\"marker_header\">Status:</span> Offline</p>';
        $info .= '</div>';
        $infoWindow[] = $info;
        $infoArray[] = $infoWindow;
        if (!empty($data->lat_long)) {
            $array = [];
            $latLong = explode(',', $data->lat_long);
            $array[] = $info; //Yii::$app->general->getmultiforeignkey($data->travelCode, ['userCode'], 'name');
            $array[] = !empty($latLong[0]) ? (float) $latLong[0] : 0;
            $array[] = !empty($latLong[1]) ? (float) $latLong[1] : 0;
            $latLongArray[] = $array;
        }
    }
}

if (empty($latLongArray)) {
    $latLongArray[] = ['India', 20.5937, 78.9629];
}
$infoArray = json_encode($infoArray);
$latLongArray = json_encode($latLongArray);
//END: Google Map parsing // change google map to leaflet map

$asset_path = '/themes/eipl/assets/';//Url::to(['/themes/eipl/assets/']);
?>

<link rel="stylesheet" href="<?= $asset_path . '/css/' ?>leaflet.css" />
<link rel="stylesheet" href="<?= $asset_path . '/css/' ?>Control.FullScreen.css" />
<script src="<?= $asset_path . '/js/' ?>leaflet.js"></script>
<script src="<?= $asset_path . '/js/' ?>Control.FullScreen.js"></script>
<div class="panel-body pad-10">
    <div class="row">
        <div class="col-sm-12">
            <div id="map"></div>
        </div> 
    </div>
</div>

<?php
$script = "
var asset_path = '" . $asset_path . "';
var locations = '" . $latLongArray . "';
var locations=$.parseJSON(locations);
var gmap = L.map('map').setView([locations[0][1], locations[0][2]], 6);

var LeafIcon = L.Icon.extend({
    options: {
       iconSize:     [25, 41],
       shadowSize:   [40, 40],
       iconAnchor:   [0, 0],
       shadowAnchor: [0, 0],
       popupAnchor:  [12, 0]
    }
});
var greenIcon = new LeafIcon({
    iconUrl: asset_path + '/img/marker-icon.png',
    shadowUrl: asset_path + '/img/marker-shadow.png'
})
L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
    maxZoom: 18,
    attribution: '',
    id: 'mapbox.streets'
}).addTo(gmap);
$.each(locations, function(key, val) {
    L.marker([val[1],val[2]]).addTo(gmap)
            .bindPopup(val[0]);
});
//    google.maps.event.addDomListener(window, 'load', initMap);
";
$this->registerJs($script, View::POS_READY, 'live_tracking_map');
?>
