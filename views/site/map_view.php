<?php

use yii\web\View;

$this->title = Yii::t('app', 'Travel Details');
//$this->params['backUrl'] = Url::to(['/complaint/tbl-complaint/index']);
?>
<!--<script async defer
        src="https://maps.googleapis.com/maps/api/js?key=AIzaSyAIJ6wsUfGZ7nWUitkF4ZIhZVSkacpgkPg">
</script>-->
<div class="block shadow-z-1 paddingview">
    <div class="block-title">
        <h1>Travel Details</h1>
    </div>
    <!--<div id="map">-->

    <!--</div>-->
</div>
<?php

$point1 = array("lat" => "23.0437731", "long" => "72.6433566");
$point2 = array("lat" => "23.0288156", "long" => "72.5907148");
$km = distanceCalculation($point1['lat'], $point1['long'], $point2['lat'], $point2['long']); // Calculate distance in kilometres (default)
echo $km;

function distanceCalculation($point1_lat, $point1_long, $point2_lat, $point2_long, $unit = 'km', $decimals = 2) {
    // Calculate the distance in degrees
    $degrees = rad2deg(acos((sin(deg2rad($point1_lat)) * sin(deg2rad($point2_lat))) + (cos(deg2rad($point1_lat)) * cos(deg2rad($point2_lat)) * cos(deg2rad($point1_long - $point2_long)))));

    // Convert the distance in degrees to the chosen unit (kilometres, miles or nautical miles)
    switch ($unit) {
        case 'km':
            $distance = $degrees * 111.13384; // 1 degree = 111.13384 km, based on the average diameter of the Earth (12,735 km)
            break;
        case 'mi':
            $distance = $degrees * 69.05482; // 1 degree = 69.05482 miles, based on the average diameter of the Earth (7,913.1 miles)
            break;
        case 'nmi':
            $distance = $degrees * 59.97662; // 1 degree = 59.97662 nautic miles, based on the average diameter of the Earth (6,876.3 nautical miles)
    }
    return round($distance, $decimals);
}
?>
<?php

$script = "
//    function initMap() {
        var map = new google.maps.Map(document.getElementById('map'), {
            zoom: 13,
            center: {lat: 26.4500688, lng: 80.3331902},
            mapTypeId: 'terrain',
             minZoom: 13
        });

        var flightPlanCoordinates = [
            {lat: 26.4500688,lng: 80.3331902},
            {lat: 26.4502754,lng: 80.3362687},
            {lat: 26.4489887,lng: 80.3417592},
            {lat: 26.4565144,lng: 80.3471883},
        ];
        var flightPath = new google.maps.Polyline({
            path: flightPlanCoordinates,
            geodesic: true,
            strokeColor: '#FF0000',
            strokeOpacity: 1.0,
            strokeWeight: 2
        });

        flightPath.setMap(map);
//    }
";
//Yii::$app->view->registerJs($script, View::POS_END, 'display-map');
?>