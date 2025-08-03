<?php 

include("../assets/web_header.php");
include("../includes/functions.php");

?>

<?php

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'boarding_house_finder';
$conns = new mysqli($host, $user, $pass, $db);
if ($conns->connect_error) {
    die('Connection failed: ' . $conns->connect_error);
}

$filters = $_GET; // or sanitize if needed
$data = fetch_filtered_boarding_houses($conns, $filters);

$card_data = $data['cards'];
$markers = $data['markers'];


?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CMHSU Bh Catalog</title>
    <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
    rel="stylesheet"
/>
</head>
<body>
    <!-- -->
    <!-- this is the map div diri ni gina summon ang mappa for the bh_catalog page kag ginagamitan ni javascript paramabutabg
     d anbg bewsit nga mapa 
      -->
    <div class="map" id="map">
    </div>
    <!-- end na sang bwesit nga mapa -->

    <!-- Toggle Button -->


<!-- Sidebar -->
<div id="filterSidebar" style="
  position: fixed;
  top: 0;
  left: -300px;
  width: 250px;
  height: 100%;
  background-color: #f8f8f8;
  box-shadow: 2px 0 5px rgba(0,0,0,0.2);
  padding: 20px;
  transition: left 0.3s ease;
  z-index: 999;
  overflow-y: auto;
">

  <!-- Filter Form -->
  <form method="GET" id="myForm">
    <h3>Filters</h3>

    <strong>Amenities</strong><br>
    <label><input type="checkbox" name="wifi" <?= isset($_GET['wifi']) ? 'checked' : '' ?>> WiFi</label><br>
    <label><input type="checkbox" name="water" <?= isset($_GET['water']) ? 'checked' : '' ?>> Water</label><br>
    <label><input type="checkbox" name="washing_machine" <?= isset($_GET['washing_machine']) ? 'checked' : '' ?>> Washing Machine</label><br>
    <label><input type="checkbox" name="electricity" <?= isset($_GET['electricity']) ? 'checked' : '' ?>> Electricity</label><br>
    <label><input type="checkbox" name="aircon" <?= isset($_GET['aircon']) ? 'checked' : '' ?>> Aircon</label><br>
    <label><input type="checkbox" name="fan" <?= isset($_GET['fan']) ? 'checked' : '' ?>> Fan</label><br>
    <label><input type="checkbox" name="stove" <?= isset($_GET['stove']) ? 'checked' : '' ?>> Stove</label><br><br>

    <strong>Permits</strong><br>
    <label><input type="checkbox" name="business_permit" <?= isset($_GET['business_permit']) ? 'checked' : '' ?>> Business</label><br>
    <label><input type="checkbox" name="sanitary_permit" <?= isset($_GET['sanitary_permit']) ? 'checked' : '' ?>> Sanitary</label><br>
    <label><input type="checkbox" name="fis_permit" <?= isset($_GET['fis_permit']) ? 'checked' : '' ?>> FIS</label><br><br>

    <strong>Price Range</strong><br>
    Min: <input type="number" name="min_price" value="<?= $_GET['min_price'] ?? '' ?>"><br>
    Max: <input type="number" name="max_price" value="<?= $_GET['max_price'] ?? '' ?>"><br><br>

    <strong>BH Type</strong><br>
    <?php
    $types = ['Apartment', 'Boarding house', 'Dormitory'];
    foreach ($types as $type) {
        $checked = (isset($_GET['bh_type']) && in_array($type, $_GET['bh_type'])) ? 'checked' : '';
        echo "<label><input type='checkbox' name='bh_type[]' value='$type' $checked> $type</label><br>";
    }
    ?>

    <br>
    <button type="button" onclick="document.getElementById('myForm').reset()">Reset</button>
    <button type="submit">Apply Filter</button>
  </form>
</div>

<!-- 🔍 Search bar -->
<form method="get" class="search-form" style="margin-bottom: 20px;">
  <input type="text" name="search" placeholder="Search boarding house..." value="<?= isset($_GET['search']) ? htmlspecialchars($_GET['search']) : '' ?>" />
  <button type="submit">Search</button>
</form>

<button onclick="toggleSidebar()" style="position:absolute;top: 80%;
  left: 50%;
  transform: translate(-50%, -50%);">Filter</button>

<!-- 🏘️ Cards Section -->
<div class="bhouse_cards_cont">
  <?php if (empty($card_data)): ?>
    <p>No boarding houses found<?= isset($_GET['search']) && $_GET['search'] !== '' ? " for '" . htmlspecialchars($_GET['search']) . "'" : '' ?>.</p>
  <?php else: ?>
    <?php foreach ($card_data as $row): ?>
      <div class="bhouse_cards">
        <?php if (!empty($row['sample_blob'])): ?>
          <img src="data:image/jpeg;base64,<?= base64_encode($row['sample_blob']) ?>" alt="">
        <?php else: ?>
          <div style="width: 100%; height: 150px; background: #eee; display: flex; align-items: center; justify-content: center;">
            No Image
          </div>
        <?php endif; ?>

        <p class="bhouse_title"><?= htmlspecialchars($row['bh_name']) ?></p>
        <p class="bhouse_type"><?= htmlspecialchars($row['bh_type']) ?></p>
        <p class="bhouse_price">₱<?= htmlspecialchars($row['price_range']) ?></p>
        <p class="bhouse_rating">⭐⭐⭐⭐</p>
        <button class="view-details-btn" data-id="<?= htmlspecialchars($row['bh_id']) ?>">View Details</button>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>











  <style>
    .bhouse_cards_cont {
  width: 76%;
  margin: auto;
  padding: 10px;
  display: flex;
  flex-wrap: wrap;
  gap: 40px 20px;
  border: solid 1px black;
}

/* Default card style (desktop) */
.bhouse_cards {
  flex: 0 1 260px;
  height: 300px;
  border: solid 1px black;
  padding: 10px;
  background: #fff;
}

@media (max-width: 1024px) {
  .bhouse_cards_cont{
    width: 90%;
  }
}

/* For screens ≤ 500px — force 2 cards per row */
@media (max-width: 500px) {
  .bhouse_cards {
    flex: 0 1 calc(43% - 10px); /* 2 cards per row, with space */
  }

  .bhouse_cards_cont{
    width: 90%;
  }
}

/* Optional: For super small screens */
@media (max-width: 320px) {
  .bhouse_cards {
    flex: 0 1 100%;
  }
}

    .bhouse_cards img{
      height: 60%;
      border:solid 1px gray;
      width: 100%;
    }


  </style>


  <!-- -->
  <!-- dialog ni para sa bwesit nga mapa like gamay nga detalyi sa mapa ah bttw gagamit ni ajax connected ni sa iban nga page  -->

<dialog id="bhouseDialog">
  <div class="headings">
    

    <h1 id="myHeading">No name</h1>
    <button type="button" onclick="document.getElementById('bhouseDialog').close()"><i class="ri-close-line"></i></button>
    


  </div>
  
  
  <p id="dialog-content">Loading...</p>
  
</dialog>


<style>

  *{
    margin: 0;
  }
.headings {
  display: flex;
  justify-content: space-between;
  align-items: center;
  position: sticky;
  top: 0;
  left: 0;
  right: 0;
  background: white;
  z-index: 10;
  padding: 10px 20px;
  transform: translateY(-20px);
  padding-top: 30px;

  border-bottom: 1px solid #ccc; /* optional separator */
}

  .headings button{
    background-color: white;
    border: none;
    font-size: 20px;
    cursor: pointer;
    transition: 1s;
    
  }
 .headings button:hover{
  background-color: lightgray;

 }
</style>


<!--end na sang bwesit nga  dialog nga may ajax nga para sa viewing sang gamay nga detalye sa mga teribolis nga mga boarding house -->
<!-- -->
<!-- -->


</body>
</html>



<style>

  /* */
  /* amo ni sa ang style sa bwesit nga mapa nothing good at this only height */
  
    #map{
        height: 50vh;
    }

    /* end na sang bwesit nga mapa design  */
    /* */


</style>

<script>
    function initMap() {
    const map = new google.maps.Map(document.getElementById("map"), {
      center: { lat: 10.176382, lng: 122.857408 },
      zoom: 16,
      styles: [
    {
      featureType: "poi.business", 
      elementType: "all",
      stylers: [{ visibility: "off" }]
    }
    ]
    });

    if (navigator.geolocation) {
    navigator.geolocation.watchPosition(
      (position) => {
        const userLatLng = {
          lat: position.coords.latitude,
          lng: position.coords.longitude
        };

        // 🔁 Update or create marker and circle only once
        if (!window.userMarker) {
          // 🔵 Add a small blue dot
          window.userMarker = new google.maps.Marker({
            position: userLatLng,
            map: map,
            icon: {
              path: google.maps.SymbolPath.CIRCLE,
              scale: 6,
              fillColor: "#4285F4",
              fillOpacity: 1,
              strokeWeight: 0
            }
          });

          // 🔵 Add a blue circle to show accuracy
          window.userCircle = new google.maps.Circle({
            strokeColor: "#4285F4",
            strokeOpacity: 0.8,
            strokeWeight: 2,
            fillColor: "#4285F4",
            fillOpacity: 0.35,
            map: map,
            center: userLatLng,
            radius: position.coords.accuracy
          });
        } else {
          // 🔄 Update positions
          window.userMarker.setPosition(userLatLng);
          window.userCircle.setCenter(userLatLng);
          window.userCircle.setRadius(position.coords.accuracy);
        }

        // 🔕 No recentering to allow user to pan freely
      },
      (error) => {
        alert("Geolocation failed make sure to have an stable internet connection: " + error.message);
      },
      {
        enableHighAccuracy: true,
        maximumAge: 0,
        timeout: 15000
      }
    );
  } else {
    alert("Your browser does not support geolocation.");
  }

// sang random text para damo space pra d magamo ang utok
  // markers mga foreach kada markers na d wa halin ni sa var nga php sa babaw atong $markers guro 
   // sang random text para damo space pra d magamo ang utok

    
    const markers = <?php echo json_encode($markers); ?>;
    console.log(markers);
    markers.forEach(m => {
    const marker = new google.maps.Marker({
      position: { lat: parseFloat(m.lat), lng: parseFloat(m.lng) },
      map: map,
      title: m.title, // amo ni ang title like kung sa php ni something liek this $m['marker_title'] basta kabalo ano ka boboi 
                            // btw sa hover lnbg ni ah way ni tupa kung i hover mo ang marker daw ma gwa ang panfgalan


      // sang random text para damo space pra d magamo ang utok
      // amo ni akon gusto nga custom label like tupad sa marker nga ngalan                       
      label: {
        text: m.title, 
        className: "marker-label"
      }
      // pwedi kadi kabutangf styles haahah nami right btw class ya ara oh para sa css basaha lng 
      // sang random text para damo space pra d magamo ang utok

    });

    // punta ni ka markerssss not foraeach
    // sang random text para damo space pra d magamo ang utok



     // sang random text para damo space pra d magamo ang utok
    // var para sa info window liek need before ka mag butang mga info windoww

    const infoWindow = new google.maps.InfoWindow(); 

     // sang random text para damo space pra d magamo ang utok
      // sang random text para damo space pra d magamo ang utok



    // ari ga trigger ni sang mga marker like kay gagamit ka foreach but silingon sakada marker nga ma pindot 
    // part ni gyapon ka foreach ha nugay pulok
    marker.addListener("click", () => {
    infoWindow.close(); // 🔒 Close previous InfoWindow

    infoWindow.setContent(`
      <div style="max-width:200px;">
        <strong>${m.title}</strong><br>
        <button id="view-${m.fk_bh_id}">View Details</button>
      </div>
    `);
  infoWindow.open(map, marker); // ma abri ka info windwo basaga lkng ah
  // end nani sang infowindow

  //
   // sang random text para damo space pra d magamo ang utok
   // amo ni sa ang data nga ajax nga connected sa modal sa html 
   // atong view details sa info window

  google.maps.event.addListenerOnce(infoWindow, 'domready', () => {
  const btn = document.getElementById(`view-${m.fk_bh_id}`);
  if (btn) btn.addEventListener('click', () => {
    showBhouseModal(m.fk_bh_id);
  });
});



  
    });
     // sang random text para damo space pra d magamo ang utok
      // sang random text para damo space pra d magamo ang utok

  




  }); // pastilan end ni sang foreach sang maapa like mag fetcg sang mga marker bala gamit foreach
  // sang random text para damo space pra d magamo ang utok
  //
  

    
    }

    

</script>

<script>
  let modalMap,
      modalUserMarker,
      modalDirectionsService,
      modalDirectionsRenderer,
      modalDestinationMarker;

  let cachedUserLocation = null; // 🌟 Store user's location here

  function initModalRouteMap() {
    const mapEl = document.getElementById("modal-route-map");
    const infoEl = document.getElementById("route-info-modal");
    if (!mapEl) return;

    mapEl.innerHTML = "";
    if (infoEl) infoEl.innerHTML = "Loading map...";

    const destLat = parseFloat(mapEl.dataset.destLat),
          destLng = parseFloat(mapEl.dataset.destLng);
    const destination = { lat: destLat, lng: destLng };
    const bhousename = mapEl.dataset.bhouseId;

    document.getElementById("myHeading").innerText = bhousename;

    function proceedWithMap(userLatLng) {
      modalMap = new google.maps.Map(mapEl, {
        center: destination,
        zoom: 18
      });

      modalDestinationMarker = new google.maps.Marker({
        position: destination,
        map: modalMap,
        title: "Boarding House"
      });

      modalUserMarker = new google.maps.Marker({
        position: userLatLng,
        map: modalMap,
        icon: {
          path: google.maps.SymbolPath.CIRCLE,
          scale: 6,
          fillColor: "#4285F4",
          fillOpacity: 1,
          strokeWeight: 0
        }
      });

      new google.maps.Circle({
        strokeColor: "#4285F4",
        strokeOpacity: 0.8,
        strokeWeight: 2,
        fillColor: "#4285F4",
        fillOpacity: 0.35,
        map: modalMap,
        center: userLatLng,
        radius: 50
      });

      modalDirectionsService = new google.maps.DirectionsService();
      modalDirectionsRenderer = new google.maps.DirectionsRenderer({
        map: modalMap,
        suppressMarkers: true
      });

      modalDirectionsService.route({
        origin: userLatLng,
        destination: destination,
        travelMode: google.maps.TravelMode.WALKING
      }, (response, status) => {
        if (status === google.maps.DirectionsStatus.OK) {
          modalDirectionsRenderer.setDirections(response);
          const leg = response.routes[0].legs[0];
          if (infoEl) {
            infoEl.innerHTML = `🚶 Distance: ${leg.distance.text} · 🕒 ${leg.duration.text}`;
          }
        } else {
          if (infoEl) infoEl.textContent = "❌ Route error.";
        }
      });
    }

    // Reuse cached location if available
    if (cachedUserLocation) {
      proceedWithMap(cachedUserLocation);
    } else if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(
        pos => {
          cachedUserLocation = {
            lat: pos.coords.latitude,
            lng: pos.coords.longitude
          };
          proceedWithMap(cachedUserLocation);
        },
        err => {
          alert("📍 Geolocation failed: " + err.message);
          if (infoEl) infoEl.textContent = "❌ Could not get your location.";
        },
        {
          enableHighAccuracy: true,
          timeout: 5000,
          maximumAge: 10000
        }
      );
    } else {
      alert("Geolocation not supported.");
      if (infoEl) infoEl.textContent = "❌ Geolocation not supported.";
    }
  }

  function showBhouseModal(bhouseId) {
    const dialog = document.getElementById("bhouseDialog");

    // Reset all global map objects
    modalMap = null;
    modalUserMarker = null;
    modalDirectionsService = null;
    modalDirectionsRenderer = null;
    modalDestinationMarker = null;

    fetch('get_bhouse.php?bhouse_id=' + bhouseId)
      .then(res => res.text())
      .then(html => {
        document.getElementById("dialog-content").innerHTML = html;
        dialog.showModal();
        setTimeout(initModalRouteMap, 200);
      });
  }

  // Listen for all view buttons
  document.querySelectorAll('.view-details-btn').forEach(btn => {
    btn.addEventListener('click', () => showBhouseModal(btn.dataset.id));
  });
</script>











<style>

  /*
  kita muni amo ni sa ang style ka marker nga customize like ang title nga makita mo sang tupad ka marker
  */
  .marker-label {
  position: absolute;         /* Add this */
  top: 50%;                   /* Center vertically relative to marker */
  left: 50%;                  /* Center horizontally relative to marker */
  transform: translate(20px, -50%); /* Move it right, but keep it vertically centered */
  
  color: black;
  font-size: 13px;
  font-weight: bold;
  background: white;
  padding: 2px 4px;
  border-radius: 4px;
  border: 1px solid gray;
  white-space: nowrap;        /* Optional: prevents the label from wrapping */
}

dialog#bhouseDialog {
  /* Make sure you override the UA default positioning */
  position: fixed;  
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  
  width: 45%;
  height: 90vh;

  background-color: white;
  border: 1px solid #ccc;
 
  box-shadow: 0 0 10px rgba(0,0,0,0.3);
  border-radius: 8px;
}

.bh-name{
  color: red;
  position: sticky
  
}
/* Optional: hide the built‑in title bar on some browsers */
dialog::backdrop {
  background: rgba(0, 0, 0, 0.4);
}


</style>

<!-- ambot nga amo ni -->
<!-- amo ni sa akon api key kiung wala ni wala tupa tanan nga mapa okay -->
<script async defer
  src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB0e_-EFJUTHB8OZcPC_xvzktLGsnMPA5g&callback=initMap">
</script>
<!-- ambot nga amo ni -->

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('filterSidebar');
    sidebar.style.left = (sidebar.style.left === '0px') ? '-300px' : '0px';
  }

  document.querySelectorAll('.view-details-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    showBhouseModal(btn.dataset.id);
  });
});

</script>

