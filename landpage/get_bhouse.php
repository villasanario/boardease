<?php
// Database connection
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'boarding_house_finder';
$conns = new mysqli($host, $user, $pass, $db);
if ($conns->connect_error) {
    die('Connection failed: ' . $conns->connect_error);
}

if (!isset($_GET['bhouse_id'])) {
    echo "Boarding house ID not provided.";
    exit;
}

$bhouse_id = $_GET['bhouse_id'];

$sql = "
  SELECT 
    bh.bh_id,
    bh.bh_name,
    d.bh_type,
    d.price_range,
    d.location,
    d.boarding_for,
    d.num_of_rooms,
    d.phone,
    m.lat,
    m.lng,
    m.title AS marker_title
  FROM boarding_house bh
  JOIN bh_details d   ON d.bh_id = bh.bh_id
  LEFT JOIN markers m ON m.fk_bh_id = bh.bh_id
  WHERE bh.bh_id = ?
";
$stmt = $conns->prepare($sql);
if (!$stmt) {
    echo "Query error: " . $conns->error;
    exit;
}
$stmt->bind_param("s", $bhouse_id);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    // sanitize for attributes
    $lat   = htmlspecialchars($row['lat'] ?? 0);
    $lng   = htmlspecialchars($row['lng'] ?? 0);
    $title = htmlspecialchars($row['marker_title'] ?? '');
    $name  = htmlspecialchars($row['bh_name']);
    $type  = htmlspecialchars($row['bh_type']);
    $price = htmlspecialchars($row['price_range']);
    $location = htmlspecialchars($row['location']);
    $board_for = htmlspecialchars($row['boarding_for']);
    $room_num = htmlspecialchars($row['num_of_rooms']);
    $phone = htmlspecialchars($row['phone']);
    ?>
    <div class="bh-container">
      <div class="bh-details">
        <h3>Location Map</h3>
        <hr>
        
      </div>

      <!-- Map placeholder with data attributes -->
    

    <!-- Route‐map placeholder: destination coords in data-attributes -->
<div id="modal-route-map"
     data-dest-lat="<?= $lat ?>"
     data-dest-lng="<?= $lng ?>"
     data-bhouse-id="<?= $row['bh_name'] ?>"
     style="height: 300px; width: 100%; margin-bottom: 10px;"></div>


<div id="route-info-modal" style="font-size: 14px; margin-bottom: 10px;"></div>


          <h4>Details</h4>
          <hr>
         <p class="bh-type">Type: <?= $type ?></p>
        <p class="bh-price">Price Range: ₱<?= $price ?></p>
       
        <p class="bh-price">Location: <?= $location ?></p>
        <p class="bh-price">Boarders for: <?= $board_for ?></p>
        <p class="bh-price">Number of Rooms: <?= $room_num ?></p>
        <p class="bh-price">Contact: <?= $phone?></p>


        <a href="view_bhouse.php?bh_id=<?php echo $row['bh_id'] ?>">View Details</a>


    <style>
      body{
        border: none;
      }
    .bh-container { display: flex; flex-direction: column; gap: 1rem; padding: 1rem; 
                    border: 1px solid #ccc; border-radius: 10px;
                    }
    .bh-details { display: flex; flex-direction: column; }
    .bh-name, .bh-type, .bh-price { margin: 4px 0; color: #333; }
    .bh-map { width: 100%; height: 300px; border-radius: 10px; }

    
    </style>
    <?php
} else {
    echo '<div class="bh-not-found">Boarding house not found.</div>';
}
$stmt->close();
$conns->close();
?>


