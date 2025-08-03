
<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'boarding_house_finder';



$conns = new mysqli($host, $user, $pass, $db);
if ($conns->connect_error) {
    die('Connection failed: ' . $conns->connect_error);
}

$bh_id = isset($_GET['bh_id']) ? $_GET['bh_id'] : '';

// === Get BH Details ===
$sql = "SELECT
            bh.bh_id, bh.bh_name, bh.bh_owner, d.bh_type, d.price_range, d.location,
            d.description, d.num_of_rooms, d.phone, d.boarding_for, p.business_permit,
            p.sanitary_permit, p.fis_permit, a.wifi, a.water, a.washing_machine,
            a.electricity, a.aircon, a.fan, a.stove
        FROM boarding_house bh
        JOIN bh_details d    ON d.bh_id = bh.bh_id
        LEFT JOIN bh_permits p ON p.bh_id = bh.bh_id
        LEFT JOIN amenities a  ON a.bh_id = bh.bh_id
        WHERE bh.bh_id = ?
        LIMIT 1";

$stmt = $conns->prepare($sql);
$stmt->bind_param("s", $bh_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

// === Get Main Image (1st image only) ===
$mainImage = null;
$mainImageSql = "SELECT image_blob FROM bh_images WHERE bh_id = ? LIMIT 1";
$mainStmt = $conns->prepare($mainImageSql);
$mainStmt->bind_param("s", $bh_id);
$mainStmt->execute();
$mainResult = $mainStmt->get_result();
if ($mainResult->num_rows > 0) {
    $mainImage = $mainResult->fetch_assoc()['image_blob'];
}
$mainStmt->close();

// === Get Other Images (skip the first) ===
$otherImages = [];
$otherImageSql = "SELECT image_blob FROM bh_images WHERE bh_id = ? LIMIT 100 OFFSET 1";
$otherStmt = $conns->prepare($otherImageSql);
$otherStmt->bind_param("s", $bh_id);
$otherStmt->execute();
$otherResult = $otherStmt->get_result();
while ($imgRow = $otherResult->fetch_assoc()) {
    $otherImages[] = $imgRow['image_blob'];
}
$otherStmt->close();




$is_logged_in = isset($_SESSION['user_id']);
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Boarding House View</title>
  <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/styles/view_bhouse.css">
</head>
<body>
  <?php include("../assets/web_header.php"); ?>
  <div class="viewhouse_cont">
    <!-- Main Image -->
    <div class="grid">
      <div class="viewhouse_main_img">
        <?php if ($mainImage): ?>
          <img src="data:image/jpeg;base64,<?= base64_encode($mainImage) ?>" alt="Main BH Image" class="main-image" id="mainImg">
        <?php endif; ?>
      </div>
      <div class="viewhouse_hero_details">
        <h2 class="price-range">₱ <?= htmlspecialchars($row['price_range']) ?></h2>
        <h1 id="bhouse_name"><?= htmlspecialchars($row['bh_name']) ?></h1>
        <div class="rat_rev_bor">
          <div class="stars">
            <h2><u>4.9 </u></h2>
            <p> ⭐⭐⭐⭐⭐</p>
          </div>
          <h1>|</h1>
          <h2><u>100</u> Ratings</h2>
          <h1>|</h1>
          <h2><u>124</u> Boarders</h2>
        </div>
        <div class="bhouse_amenities">
          <div class="part1s">
            <p><?= $row['wifi'] === 'yes' ? '✅' : '❌' ?> Free Wi-Fi </p>
            <p><?= $row['aircon'] === 'yes' ? '✅' : '❌' ?> Air Conditioning </p>
            <p><?= $row['electricity'] === 'yes' ? '✅' : '❌' ?> Electricity</p>
            <p><?= $row['fan'] === 'yes' ? '✅' : '❌' ?> Fan</p>
          </div>
          <div class="part2s">
            <p><?= $row['washing_machine'] === 'yes' ? '✅' : '❌' ?> Laundry Area</p>
            <p><?= $row['water'] === 'yes' ? '✅' : '❌' ?> Water Supply Included</p>
            <p><?= $row['stove'] === 'yes' ? '✅' : '❌' ?> Kitchen Access</p>
            <p>✅ Pet Friendly</p>
          </div>
          <div class="parts3">
            <button>Save</button>
            <button>Rent</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Other Images -->
    <div class="amotcomt">
      <h4 class="section-title">Other Images</h4>
      <div class="slider-container">
        <?php if (!empty($otherImages)): ?>
          <button class="slide-btn left" onclick="slideImages(-1)">&#8249;</button>
        <?php endif; ?>

        <div class="image-slider" id="slider">
          <?php if (!empty($otherImages)): ?>
            <?php foreach ($otherImages as $img): ?>
              <img class="gallery-img" src="data:image/jpeg;base64,<?= base64_encode($img) ?>" alt="Other Image">
            <?php endforeach; ?>
          <?php else: ?>
            <p>No other images.</p>
          <?php endif; ?>
        </div>

        <?php if (!empty($otherImages)): ?>
          <button class="slide-btn right" onclick="slideImages(1)">&#8250;</button>
        <?php endif; ?>
      </div>

      <!-- Permits -->
      <h4 class="section-title">Permits</h4>
      <div class="permits">
        <?php if ($row['business_permit']): ?>
          <img src="data:image/jpeg;base64,<?= base64_encode($row['business_permit']) ?>" class="clickable-permit">
        <?php endif; ?>
        <?php if ($row['sanitary_permit']): ?>
          <img src="data:image/jpeg;base64,<?= base64_encode($row['sanitary_permit']) ?>" class="clickable-permit">
        <?php endif; ?>
        <?php if ($row['fis_permit']): ?>
          <img src="data:image/jpeg;base64,<?= base64_encode($row['fis_permit']) ?>" class="clickable-permit">
        <?php endif; ?>
      </div>
    </div>

    <!-- Description and Room Link -->
    <div class="details">
      <h1>Boarding house Description</h1>
      <p><?= htmlspecialchars($row['description']) ?></p>
      <?php
        $stmtsss = $conns->prepare("SELECT r.room_id, r.room_name, r.room_des, r.room_availability, ri.room_img FROM rooms r LEFT JOIN room_images ri ON r.room_id = ri.room_id WHERE r.bh_id = ? AND r.room_availability = 'available' GROUP BY r.room_id");
        $stmtsss->bind_param("s", $bh_id);
        $stmtsss->execute();
        $resultss = $stmtsss->get_result();
      ?>
      <?php if ($resultss->num_rows > 0): ?>
        <a href="bhouse_room_view.php?bh_id=<?= $bh_id ?>" onclick="return checkLogin(<?= $is_logged_in ? 'true' : 'false' ?>);" class="view-rooms-btn">View Rooms: <?= $resultss->num_rows ?></a>
      <?php else: ?>
        <p class="no-rooms"><i class="ri-close-circle-line"></i> No rooms Available</p>
      <?php endif; ?>
    </div>

    <!-- Other Details -->
    <div class="other_detailss">
      <h4 class="section-title">Other Details</h4>
      <div class="list-details">
        <p>Location: <?= htmlspecialchars($row['location']) ?></p>
        <p>House type: <?= htmlspecialchars($row['bh_type']) ?></p>
        <p>Boarders for: <?= htmlspecialchars($row['boarding_for']) ?></p>
        <p>Rooms: <?= htmlspecialchars($row['num_of_rooms']) ?></p>
        <p>Phone: <?= htmlspecialchars($row['phone']) ?></p>
      </div>
    </div>
  </div>

  <!-- Modal & Viewer -->
  <?php include("modal_login.php"); ?>
  <?php include("image_viewer.php"); ?>

  <script src="scripts/viewhouse.js"></script>
</body>
</html>
