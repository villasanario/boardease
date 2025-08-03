<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'boarding_house_finder';

$conns = new mysqli($host, $user, $pass, $db);
if ($conns->connect_error) {
    die('Connection failed: ' . $conns->connect_error);
}

// Get bh_id from the URL (e.g., rooms.php?bh_id=2)
$bh_id = isset($_GET['bh_id']) ? $_GET['bh_id'] : '';

if (!empty($bh_id)) {
    // Use prepared statement for security
    $stmt = $conns->prepare("
        SELECT 
            r.room_id,
            r.room_name,
            r.room_des,
            r.room_availability,
            ri.room_img
        FROM rooms r
        LEFT JOIN room_images ri ON r.room_id = ri.room_id
        WHERE r.bh_id = ?
        GROUP BY r.room_id
    ");

    $stmt->bind_param("s", $bh_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0): ?>
        <div style="display: flex; flex-wrap: wrap; gap: 20px;">
            <?php while ($row = $result->fetch_assoc()): ?>
                <div style="width: 300px; border: 1px solid #ccc; border-radius: 8px; padding: 10px;">
                    <?php if (!empty($row['room_img'])): ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($row['room_img']) ?>" 
                             alt="Room Image" 
                             style="width: 100%; height: 200px; object-fit: cover; border-radius: 4px;">
                    <?php else: ?>
                        <div style="width: 100%; height: 200px; background: #eee; text-align: center; line-height: 200px;">
                            No Image
                        </div>
                    <?php endif; ?>

                    <h3><?= htmlspecialchars($row['room_name']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($row['room_des'])) ?></p>
                    <p><strong>Available:</strong> <?= htmlspecialchars($row['room_availability']) ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>No rooms found for this boarding house.</p>
    <?php endif;

    $stmt->close();
} else {
    echo "<p>Invalid or missing bh_id.</p>";
}

$conns->close();
?>
