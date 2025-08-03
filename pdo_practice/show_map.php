<!DOCTYPE html>
<html>
  <head>
    <title>Simple Google Map</title>
    <style>
      #map {
        height: 400px;
        width: 100%;
      }
    </style>
  </head>
  <body>
    <h3>My Google Map</h3>
    <div id="map"></div>

    <script>
      function initMap() {
        const location = { lat: 10.2926, lng: 123.902 }; // Example: Cebu City
        const map = new google.maps.Map(document.getElementById("map"), {
          zoom: 12,
          center: location,
        });
        new google.maps.Marker({
          position: location,
          map: map,
        });
      }
    </script>

    <script async
      src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB0e_-EFJUTHB8OZcPC_xvzktLGsnMPA5g&callback=initMap">
    </script>
  </body>
</html>