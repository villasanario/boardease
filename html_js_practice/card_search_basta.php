<?php 

$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'boarding_house_finder';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}


$where = [];
$params = [];
$param_types = '';

if (!empty($_GET['search_term'])) {
    $searchTerm = '%' . trim($_GET['search_term']) . '%';
    $where[]  = 'bh.bh_name LIKE ?';
    $params[] = $searchTerm;
    $param_types .= 's';
}
if (!empty($_GET['bh_type'])) {
    $where[]  = 'd.bh_type = ?';
    $params[] = $_GET['bh_type'];
    $param_types .= 's';
}
if (isset($_GET['price_min']) && $_GET['price_min'] !== '') {
    $where[]  = 'CAST(SUBSTRING_INDEX(d.price_range, "-", 1) AS SIGNED) >= ?';
    $params[] = (int)$_GET['price_min'];
    $param_types .= 'i';
}
if (isset($_GET['price_max']) && $_GET['price_max'] !== '') {
    $where[]  = 'CAST(SUBSTRING_INDEX(d.price_range, "-", -1) AS SIGNED) <= ?';
    $params[] = (int)$_GET['price_max'];
    $param_types .= 'i';
}
foreach (['business_permit', 'sanitary_permit', 'fis_permit'] as $perm) {
  if (!empty($_GET[$perm])) {
      $where[] = "p.$perm IS NOT NULL AND LENGTH(p.$perm) > 0";
  }
}
foreach (['wifi', 'water', 'washing_machine', 'electricity', 'aircon', 'fan', 'stove'] as $amen) {
    if (!empty($_GET[$amen])) {
        $where[] = "a.$amen = 'yes'";
    }
}

$sql = "
SELECT bh.bh_id, bh.bh_name, d.bh_type, d.price_range, d.location, d.description, d.num_of_rooms, d.phone, d.boarding_for,
       p.business_permit, p.sanitary_permit, p.fis_permit,
       a.wifi, a.water, a.washing_machine, a.electricity, a.aircon, a.fan, a.stove,
       (SELECT image_blob FROM bh_images WHERE bh_images.bh_id = bh.bh_id LIMIT 1) AS sample_blob,
       m.lat, m.lng, m.title
FROM boarding_house bh
JOIN bh_details d    ON d.bh_id = bh.bh_id
LEFT JOIN bh_permits p ON p.bh_id = bh.bh_id
LEFT JOIN amenities a  ON a.bh_id = bh.bh_id
LEFT JOIN markers m    ON m.fk_bh_id = bh.bh_id";
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY bh.bh_name';

$stmt = $conn->prepare($sql);
if ($stmt === false) {
    die('MySQL prepare error: ' . $conn->error);
}
if (!empty($params)) {
    if (!$stmt->bind_param($param_types, ...$params)) {
        die('MySQL bind_param error: ' . $stmt->error);
    }
}
if (!$stmt->execute()) {
    die('MySQL execute error: ' . $stmt->error);
}
$result = $stmt->get_result();

?>