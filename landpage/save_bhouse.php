<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'boarding_house_finder';

$conns = new mysqli($host, $user, $pass, $db);
if ($conns->connect_error) {
    die('Connection failed: ' . $conns->connect_error);
}
include("../includes/web_header.php");

if (!isset($_SESSION['user_id'])) {
    echo "Not logged in.";
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "
SELECT 
    sbh.bh_id,
    bh.bh_name,
    d.bh_type,
    d.price_range,
    (
        SELECT image_blob 
        FROM bh_images 
        WHERE bh_id = sbh.bh_id 
        LIMIT 1
    ) AS image_blob
FROM save_bhouse sbh
JOIN boarding_house bh ON bh.bh_id = sbh.bh_id
JOIN bh_details d ON d.bh_id = sbh.bh_id
WHERE sbh.user_id = ?
";

$stmt = $conns->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<style>
/* Global reset */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

/* Table container for responsiveness */
.table-container {
    width: 70%;
    margin: 20px auto; /* This still centers the table */
    overflow-x: auto;
}

@media (max-width: 768px) {
    .table-container {
        width: 100%;
    }
}

.modern-table {
    border-collapse: collapse;
    width: 100%;
    font-family: "Segoe UI", Tahoma, sans-serif;
    font-size: 14px;
    background-color: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
}

.modern-table th, 
.modern-table td {
    padding: 10px 12px;
    text-align: left;
}

.modern-table th {
    background-color: #1E90FF;
    color: white;
    font-weight: 600;
}

.modern-table tr:nth-child(even) {
    background-color: #f9f9f9;
}

.modern-table tr:hover {
    background-color: #f1f7ff;
}

.modern-table a {
    color: #1E90FF;
    text-decoration: none;
    font-weight: 500;
}

.modern-table a:hover {
    text-decoration: underline;
}

.modern-img {
    width: 42px;
    height: 42px;
    border-radius: 4px;
    object-fit: cover;
}
</style>

<div class="table-container">
    <table class="modern-table">
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Type</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td>
                    <?php if ($row['image_blob']): ?>
                        <img class="modern-img" src="data:image/jpeg;base64,<?= base64_encode($row['image_blob']) ?>">
                    <?php else: ?>
                        <span style="color:gray;">No Image</span>
                    <?php endif; ?>
                </td>
                <td><?= htmlspecialchars($row['bh_name']) ?></td>
                <td><?= htmlspecialchars($row['bh_type']) ?></td>
                <td><?= htmlspecialchars($row['price_range']) ?></td>
                <td><a href="view_bh.php?bh_id=<?= $row['bh_id'] ?>">View</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
</div>

<?php
$stmt->close();
?>
