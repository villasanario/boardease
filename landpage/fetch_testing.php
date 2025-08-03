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
?>
<!DOCTYPE html>
<html>
<head>
    <title>Boarding House Details</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        .container { max-width: 900px; margin: auto; border: 1px solid #ccc; padding: 20px; border-radius: 8px; }
        img.main-img { width: 100%; max-height: 400px; object-fit: cover; border-radius: 10px; }
        img.gallery-img { width: 150px; height: 120px; object-fit: cover; margin: 5px; border: 1px solid #ccc; border-radius: 4px; }
        .gallery { display: flex; flex-wrap: wrap; gap: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($row): ?>
            <h2>Boarding House: <?= htmlspecialchars($row['bh_name']) ?></h2>

            <?php if ($mainImage): ?>
                <h3>Main Image</h3>
                <img class="main-img" src="data:image/jpeg;base64,<?= base64_encode($mainImage) ?>" alt="Main BH Image">
            <?php endif; ?>

            <p><strong>ID:</strong> <?= htmlspecialchars($row['bh_id']) ?></p>
            <p><strong>Owner:</strong> <?= htmlspecialchars($row['bh_owner']) ?></p>
            <p><strong>Type:</strong> <?= htmlspecialchars($row['bh_type']) ?></p>
            <p><strong>Price Range:</strong> <?= htmlspecialchars($row['price_range']) ?></p>
            <p><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
            <p><strong>Description:</strong> <?= htmlspecialchars($row['description']) ?></p>
            <p><strong>Rooms:</strong> <?= htmlspecialchars($row['num_of_rooms']) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']) ?></p>
            <p><strong>Boarding For:</strong> <?= htmlspecialchars($row['boarding_for']) ?></p>

            <h3>Permits</h3>
            <?php if ($row['business_permit']): ?>                
                    <img src="data:image/jpeg;base64,<?= base64_encode($row['business_permit']) ?>" width="300">               
            <?php endif; ?>
            <?php if ($row['sanitary_permit']): ?>
                    <img src="data:image/jpeg;base64,<?= base64_encode($row['sanitary_permit']) ?>" width="300">
            <?php endif; ?>
            <?php if ($row['fis_permit']): ?>
                    <img src="data:image/jpeg;base64,<?= base64_encode($row['fis_permit']) ?>" width="300">
            <?php endif; ?>

            <h3>Amenities</h3>
<ul>
    <li><?= $row['wifi'] === 'yes' ? '✅' : '❌' ?> WiFi</li>
    <li><?= $row['water'] === 'yes' ? '✅' : '❌' ?> Water</li>
    <li><?= $row['washing_machine'] === 'yes' ? '✅' : '❌' ?> Washing Machine</li>
    <li><?= $row['electricity'] === 'yes' ? '✅' : '❌' ?> Electricity</li>
    <li><?= $row['aircon'] === 'yes' ? '✅' : '❌' ?> Aircon</li>
    <li><?= $row['fan'] === 'yes' ? '✅' : '❌' ?> Fan</li>
    <li><?= $row['stove'] === 'yes' ? '✅' : '❌' ?> Stove</li>
</ul>


            <?php if (!empty($otherImages)): ?>
                <h3>Other Images</h3>
                <div class="gallery">
                    <?php foreach ($otherImages as $img): ?>
                        <img class="gallery-img" src="data:image/jpeg;base64,<?= base64_encode($img) ?>" alt="Other Image">
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <p>No boarding house found.</p>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$stmt->close();
$conns->close();
?>
