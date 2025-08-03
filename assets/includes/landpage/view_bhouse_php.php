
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
