
        function bindMap(lat, long, location)
        {
            var map;
            $('#locationMap').modal('show');
            $('#locationMap').on("shown.bs.modal", function() {
                var marker = new google.maps.Marker({
                    position: new google.maps.LatLng(lat, long), });

                map = new google.maps.Map(document.getElementById('map-canvas'), {
                    zoom: 19,
                    center: new google.maps.LatLng(lat, long),
                    mapTypeId: google.maps.MapTypeId.ROADMAP,
                    mapTypeControl: false,
                    streetViewControl: false,
                    disableDefaultUI: true,
                    panControl: false,
                    zoomControlOptions: {
                        position: google.maps.ControlPosition.LEFT_BOTTOM
                    }
                });
                marker.setMap(map);

                var infowindow = new google.maps.InfoWindow({
                    content: location
                });
                google.maps.event.addListener(marker, 'click', function() {
                    infowindow.setContent(location);
                    infowindow.open(map, marker);
                });
            });

        }