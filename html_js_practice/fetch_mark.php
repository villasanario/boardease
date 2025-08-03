<!DOCTYPE html>
<html>
<head>
  <title>Simple Map</title>
  <style>
    #map { height: 100vh; width: 100%; }
  </style>
</head>
<body>

<?php 
$markers = [
    ['lat' => 10.1939, 'lng' => 122.8619], // Binalbagan
    ['lat' => 10.1010, 'lng' => 122.8706]  // Himamaylan
];
?>

<div id="map"></div>

<script>
  function initMap() {
    const map = new google.maps.Map(document.getElementById("map"), {
      center: { lat: 10.15, lng: 122.86 },
      zoom: 19
    });

    const markers = <?php echo json_encode($markers); ?>;
    markers.forEach(m => {
      new google.maps.Marker({
        position: { lat: parseFloat(m.lat), lng: parseFloat(m.lng) },
        map: map
        
      });
    });
  }
</script>

<!-- Replace YOUR_API_KEY with your actual Google Maps API key -->
<script async defer
  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB0e_-EFJUTHB8OZcPC_xvzktLGsnMPA5g&callback=initMap">
</script>

</body>
</html>