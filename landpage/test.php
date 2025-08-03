<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'boarding_house_finder';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

// Build WHERE clause based on filters
$where = "WHERE 1=1";

// Amenities
if (isset($_GET['wifi'])) $where .= " AND a.wifi = 'yes'";
if (isset($_GET['water'])) $where .= " AND a.water = 'yes'";
if (isset($_GET['washing_machine'])) $where .= " AND a.washing_machine = 'yes'";
if (isset($_GET['electricity'])) $where .= " AND a.electricity = 'yes'";
if (isset($_GET['aircon'])) $where .= " AND a.aircon = 'yes'";
if (isset($_GET['fan'])) $where .= " AND a.fan = 'yes'";
if (isset($_GET['stove'])) $where .= " AND a.stove = 'yes'";

// Permits
if (isset($_GET['business_permit'])) $where .= " AND p.business_permit IS NOT NULL";
if (isset($_GET['sanitary_permit'])) $where .= " AND p.sanitary_permit IS NOT NULL";
if (isset($_GET['fis_permit'])) $where .= " AND p.fis_permit IS NOT NULL";


// Price Range
if (!empty($_GET['min_price'])) {
    $min = (int)$_GET['min_price'];
    $where .= " AND d.price_range >= $min";
}
if (!empty($_GET['max_price'])) {
    $max = (int)$_GET['max_price'];
    $where .= " AND d.price_range <= $max";
}

// BH Type (checkboxes - multiple values)
if (!empty($_GET['bh_type']) && is_array($_GET['bh_type'])) {
    $types = array_map(function($type) use ($conn) {
        return "'" . $conn->real_escape_string($type) . "'";
    }, $_GET['bh_type']);
    $where .= " AND d.bh_type IN (" . implode(",", $types) . ")";
}


$sql = "
SELECT bh.bh_id, bh.bh_name, d.bh_type, d.price_range,
       (SELECT image_blob FROM bh_images WHERE bh_images.bh_id = bh.bh_id LIMIT 1) AS sample_blob
FROM boarding_house bh
JOIN bh_details d ON d.bh_id = bh.bh_id
LEFT JOIN bh_permits p ON p.bh_id = bh.bh_id
LEFT JOIN amenities a  ON a.bh_id = bh.bh_id
LEFT JOIN markers m    ON m.fk_bh_id = bh.bh_id
$where
";

$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Boarding House Finder</title>
</head>
<body style="font-family: Arial;">

<div style="display: flex; gap: 30px;">

  <!-- Sidebar Filter -->
  <form method="GET" style="width: 250px; border-right: 1px solid #ccc; padding-right: 20px;">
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
    <button type="submit">Apply Filter</button>
  </form>

  <!-- Cards -->
  <div style="display: flex; flex-wrap: wrap; gap: 20px;">
    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
      <div style="border: 1px solid #ccc; border-radius: 8px; padding: 15px; width: 250px;">
        <?php if (!empty($row['sample_blob'])): ?>
          <img src="data:image/jpeg;base64,<?= base64_encode($row['sample_blob']) ?>" alt="BH Image" style="width: 100%; height: 150px; object-fit: cover; border-radius: 6px;">
        <?php else: ?>
          <div style="width: 100%; height: 150px; background: #eee; display: flex; align-items: center; justify-content: center; border-radius: 6px;">
            No Image
          </div>
        <?php endif; ?>

        <h3 style="margin: 10px 0 5px; font-size: 1.2em;"><?= htmlspecialchars($row['bh_name']) ?></h3>
        <p style="margin: 0; color: gray;">Type: <?= htmlspecialchars($row['bh_type']) ?></p>
        <p style="margin: 5px 0 0;">Price: ₱<?= htmlspecialchars($row['price_range']) ?></p>
      </div>
    <?php endwhile; ?>
  </div>

</div>

</body>
</html>
