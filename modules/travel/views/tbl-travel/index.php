<?php

use yii\web\View;
use yii\helpers\Url;

$this->title = Yii::t('app', 'Travel Details');
$this->params['searchFilter'] = true;
$array = [];
$mapArray = [];
if (!empty($data)) {
    foreach ($data as $key => $latLong) {
        $latlongArray = [];
        $coOrdArray = [];
        $explode = explode(',', $latLong);
        if (!empty($explode[0]) && !empty($explode[1])) {
            $latlongArray['lat'] = (float) $explode[0];
            $latlongArray['lng'] = (float) $explode[1];
            $coOrdArray[] = (float) $explode[1];
            $coOrdArray[] = (float) $explode[0];
            $mapArray[] = $coOrdArray;
            $array[] = $latlongArray;
        }
    }
}

$totalKm = '';
if (!empty($array)) {
    $count = count($array);
    $lastKey = $count - 1;
    $startLatLng = $array[0];
    $endLatLng = $array[$lastKey];
    $totalKm = Yii::$app->general->distanceCalculation($startLatLng['lat'], $startLatLng['lng'], $endLatLng['lat'], $endLatLng['lng']);
}
$centerJson = !empty($array) ? $array[0] : $array;
$centerJson = array_values($centerJson);
// $mainJson = json_encode($array);
?>
<!-- <script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAIJ6wsUfGZ7nWUitkF4ZIhZVSkacpgkPg">
</script> -->
<?php
$asset_path = Url::to(['/themes/eipl/assets/']);
?>

<link rel="stylesheet" href="<?= $asset_path . '/css/' ?>leaflet.css" />
<script src="<?= $asset_path . '/js/' ?>leaflet.js"></script>

<div class="block shadow-z-1 paddingview">
    <div class="block-title">
        <h1>Travel Details</h1>
    </div>
    <div id="map">

    </div>
    <h4><b>Total Km:: </b><?= $totalKm ?></h4>
</div>
<?php echo $this->render('@app/components/views/_search_filter', ['model' => $searchModel]); ?>

<script type="text/javascript">
    var map_array = <?php echo json_encode($mapArray); ?>;
    var freeBus = {
        "type": "FeatureCollection",
        "features": [
            {
                "type": "Feature",
                "geometry": {
                    "type": "LineString",
                    "coordinates": map_array
                },
                "properties": {
                    "popupContent": "",
                    "underConstruction": false
                },
                "id": 1
            }
        ]
    };

    var center_json = <?php echo json_encode($centerJson); ?>;
    var map = L.map('map').setView(center_json, 13);

    L.tileLayer('https://api.tiles.mapbox.com/v4/{id}/{z}/{x}/{y}.png?access_token=pk.eyJ1IjoibWFwYm94IiwiYSI6ImNpejY4NXVycTA2emYycXBndHRqcmZ3N3gifQ.rJcFIG214AriISLbB6B5aw', {
        maxZoom: 18,
        attribution: '',
        id: 'mapbox.streets'
    }).addTo(map);


    var baseballIcon = L.icon({
        iconUrl: 'baseball-marker.png',
        iconSize: [32, 37],
        iconAnchor: [16, 37],
        popupAnchor: [0, -28]
    });


    function onEachFeature(feature, layer) {
        var popupContent = "<p>Travel Route.</p>";

        if (feature.properties && feature.properties.popupContent) {
            popupContent += feature.properties.popupContent;
        }

        layer.bindPopup(popupContent);
    }


    L.geoJSON(freeBus, {
        filter: function (feature, layer) {
            if (feature.properties) {
                // If the property "underConstruction" exists and is true, return false (don't render features under construction)
                return feature.properties.underConstruction !== undefined ? !feature.properties.underConstruction : true;
            }
            return false;
        },
        onEachFeature: onEachFeature
    }).addTo(map);
</script>
