<?php
// These values can come from a database or GET parameters, etc.

?>

<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $lat = $_POST['lat'] ?? '';
    $lng = $_POST['lng'] ?? '';
    $title = $_POST['title'] ?? '';

    echo "<h3>Received Location Data</h3>";
    echo "📍 Title: $title <br>";
    echo "🌐 Latitude: $lat <br>";
    echo "🌐 Longitude: $lng <br>";
} else {
    echo "No data received via POST.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Live Walk to <?= htmlspecialchars($title) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Roboto', sans-serif;
    }

    body, html {
      height: 100%;
      width: 100%;
      overflow: hidden;
      background-color: #f2f2f2;
    }

    #map {
      height: 100%;
      width: 100%;
      position: absolute;
      top: 0;
      left: 0;
      z-index: 1;
    }

    #output {
      position: absolute;
      top: 20px;
      left: 50%;
      transform: translateX(-50%);
      z-index: 2;
      background: rgba(255, 255, 255, 0.95);
      padding: 15px 20px;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      font-size: 15px;
      color: #333;
      max-width: 90%;
      text-align: center;
    }

    #output strong {
      color: #007bff;
    }

    @media (prefers-color-scheme: dark) {
      body {
        background-color: #111;
      }

      #output {
        background: rgba(20, 20, 20, 0.95);
        color: #eee;
      }

      #output strong {
        color: #4db8ff;
      }
    }
  </style>
</head>
<body>

<div id="output">Initializing location...</div>
<div id="map"></div>

<script>
  const destinationTitle = "<?= addslashes($title) ?>";
  const destinationLat = <?= $lat ?>;
  const destinationLng = <?= $lng ?>;
  const destinationLatLng = { lat: destinationLat, lng: destinationLng };

  let map, userMarker;
  let directionsService, directionsRenderer;

  function initMap() {
    map = new google.maps.Map(document.getElementById("map"), {
      center: destinationLatLng,
      zoom: 13,
      disableDefaultUI: true,
      gestureHandling: "greedy"
    });

    new google.maps.Marker({
      position: destinationLatLng,
      map: map,
      label: {
        text: destinationTitle[0].toUpperCase(),
        color: "white",
        fontWeight: "bold"
      },
      title: destinationTitle,
      icon: {
        url: "http://maps.google.com/mapfiles/ms/icons/red-dot.png"
      }
    });

    directionsService = new google.maps.DirectionsService();
    directionsRenderer = new google.maps.DirectionsRenderer({
      suppressMarkers: true,
      preserveViewport: true,
      polylineOptions: {
        strokeColor: "#4285F4",
        strokeWeight: 5
      }
    });
    directionsRenderer.setMap(map);

    if (navigator.geolocation) {
      navigator.geolocation.watchPosition(
        updateUserLocation,
        (err) => document.getElementById("output").innerText = "Location error: " + err.message,
        {
          enableHighAccuracy: true,
          maximumAge: 0,
          timeout: 5000,
        }
      );
    } else {
      document.getElementById("output").innerText = "Geolocation not supported by this device.";
    }
  }

  function updateUserLocation(position) {
    const userLatLng = {
      lat: position.coords.latitude,
      lng: position.coords.longitude,
    };

    if (!userMarker) {
      userMarker = new google.maps.Marker({
        position: userLatLng,
        map: map,
        icon: {
          path: google.maps.SymbolPath.CIRCLE,
          scale: 8,
          fillColor: "#00c853",
          fillOpacity: 1,
          strokeWeight: 2,
          strokeColor: "white",
        },
      });
    } else {
      userMarker.setPosition(userLatLng);
    }

    calculateDistance(userLatLng, destinationLatLng);
  }

  function calculateDistance(origin, destination) {
    directionsService.route(
      {
        origin: origin,
        destination: destination,
        travelMode: google.maps.TravelMode.WALKING,
      },
      (result, status) => {
        if (status === "OK") {
          const leg = result.routes[0].legs[0];
          const distance = leg.distance.text;
          const duration = leg.duration.text;

          document.getElementById("output").innerHTML = `
            <strong>To:</strong> ${destinationTitle}<br>
            <strong>Distance:</strong> ${distance}<br>
            <strong>Estimated Time:</strong> ${duration}
          `;

          directionsRenderer.setDirections(result);
        } else {
          document.getElementById("output").innerText = "Unable to calculate route.";
        }
      }
    );
  }
</script>

<script async defer
  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB0e_-EFJUTHB8OZcPC_xvzktLGsnMPA5g&callback=initMap">
</script>

</body>
</html>
