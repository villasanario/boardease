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

include("../includes/web_header.php");
?>

<?php

if (isset($_POST['submit_appli'])) {
    

    $user_id = $_SESSION['user_id'];
    $room_id = $_POST['room_id'];
    $bh_id = $bh_id; // Assume this variable already exists in your PHP page

    // 1. INSERT into appli_req
    $stmt1 = $conns->prepare("INSERT INTO appli_req (user_id, room_id, bh_id) VALUES (?, ?, ?)");
    $stmt1->bind_param("sss", $user_id, $room_id, $bh_id);
    $stmt1->execute();
    $appli_req_id = $conns->insert_id;
    $stmt1->close();

    // 2. appli_req_det
    $stmt2 = $conns->prepare("INSERT INTO appli_req_det (first_name, middle_name, last_name, birthday, age, course, year_sec, appli_req_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt2->bind_param("ssssissi",
        $_POST['first_name'], $_POST['middle_name'], $_POST['last_name'],
        $_POST['birthday'], $_POST['age'], $_POST['course'], $_POST['year_sec'], $appli_req_id
    );
    $stmt2->execute(); $stmt2->close();

    // 3. appli_req_address
    $stmt3 = $conns->prepare("INSERT INTO appli_req_address (street, barangay, city, province, appli_req_id) VALUES (?, ?, ?, ?, ?)");
    $stmt3->bind_param("ssssi", $_POST['street'], $_POST['barangay'], $_POST['city'], $_POST['province'], $appli_req_id);
    $stmt3->execute(); $stmt3->close();

    // 4. appli_req_img (LONGBLOB)
    $img1 = file_get_contents($_FILES['appli_req_img_1']['tmp_name']);
    $img2 = file_get_contents($_FILES['appli_req_img_2']['tmp_name']);
    $stmt4 = $conns->prepare("INSERT INTO appli_req_img (appli_req_img_1, appli_req_img_2, appli_req_id) VALUES (?, ?, ?)");
    $stmt4->bind_param("bbi", $img1, $img2, $appli_req_id);
    $stmt4->send_long_data(0, $img1);
    $stmt4->send_long_data(1, $img2);
    $stmt4->execute(); $stmt4->close();

    // 5. appli_req_record (status default = 'pending')
    $stmt5 = $conns->prepare("INSERT INTO appli_req_record (appli_req_id, status) VALUES (?, 'pending')");
    $stmt5->bind_param("i", $appli_req_id);
    $stmt5->execute(); $stmt5->close();

    echo "<script>alert('✅ Application Submitted!');</script>";

}
?>

<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<pre>";
    print_r($_POST);
    echo "</pre>";
    
    // If you're using file uploads too, also check:
    // print_r($_FILES);

    // Example: Your expected fields
    $roomId = $_POST['room_id'] ?? 'N/A';
    $name = $_POST['name'] ?? 'N/A';
    $email = $_POST['email'] ?? 'N/A';
    
    echo "Room ID: $roomId<br>";
    echo "Name: $name<br>";
    echo "Email: $email<br>";

    // Your insert code should come after this
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="viewhouse_cont">

    <div class="grid">
        <div class="viewhouse_main_img">
          <?php if ($mainImage): ?>              
                <img  src="data:image/jpeg;base64,<?= base64_encode($mainImage) ?>" alt="Main BH Image" class="main-image" id="mainImg">
          <?php endif; ?>
           
        </div>
        <div class="viewhouse_hero_details">
            <h2 style="color:orangered;background-color: #F2F2F2;padding: 10px;">₱ <?= htmlspecialchars($row['price_range']) ?></h2>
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
                    <p><?= $row['aircon'] === 'yes' ? '✅' : '❌' ?>  Air Conditioning </p>
                    <p><?= $row['electricity'] === 'yes' ? '✅' : '❌' ?> Elictricity</p>
                    <p><?= $row['fan'] === 'yes' ? '✅' : '❌' ?> Fan</p>
                </div>
               
                <div class="part2s">
                    <p><?= $row['washing_machine'] === 'yes' ? '✅' : '❌' ?> Laundry Area</p>
                    <p><?= $row['water'] === 'yes' ? '✅' : '❌' ?> Water Supply Included</p>
                    <p><?= $row['stove'] === 'yes' ? '✅' : '❌' ?> Kitchen Access</p>
                    <p>✅ Pet Friendly</p>
                </div>
                

                <div class="parts3" style="margin-left:20px;display:flex;flex-direction:column;gap:20px">
                  <button>Save</button>
                  <button>Rent</button>
                </div>

            </div>
        </div>

    </div>

    </div>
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
            $stmtsss = $conns->prepare("
                SELECT 
    r.room_id,
    r.room_name,
    r.room_des,
    r.room_availability,
    ri.room_img
FROM rooms r
LEFT JOIN room_images ri ON r.room_id = ri.room_id
WHERE r.bh_id = ? AND r.room_availability = 'available'
GROUP BY r.room_id

            ");

            $stmtsss->bind_param("s", $bh_id);
            $stmtsss->execute();
            $result = $stmtsss->get_result();

            if ($result->num_rows > 0): ?>
            <div class="room_heading" style="width: 70%;margin:auto;background-color:white;">
                <h2 style="padding: 10px;">Rooms Available</h2>
            </div>
                <div style="display: flex; flex-wrap: wrap; gap: 20px;width:70%;margin:auto">
                    
                    <?php while ($row = $result->fetch_assoc()): ?>
                        <div style=" border: 1px solid #ccc; border-radius: 8px; padding: 10px;background-color:white;">
                            <?php if (!empty($row['room_img'])): ?>
                                <img src="data:image/jpeg;base64,<?= base64_encode($row['room_img']) ?>" 
                                    alt="Room Image" 
                                    style=" height: 150px; object-fit: cover; border-radius: 4px;">
                            <?php else: ?>
                                <div style="width: 100%; height: 200px; background: #eee; text-align: center; line-height: 200px;">
                                    No Image
                                </div>
                            <?php endif; ?>

                            <h3><?= htmlspecialchars($row['room_name']) ?></h3>
                            <p><?= nl2br(htmlspecialchars($row['room_des'])) ?></p>
                            <p><strong>Available:</strong> <?= htmlspecialchars($row['room_availability']) ?></p>
                            <button onclick="openAppliModal('<?php echo $row['room_id'] ?>')">Apply</button>
                            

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

        <dialog id="appliModal" style="width: 90%; max-width: 700px; position: fixed; top: 50px; border: none; border-radius: 10px; box-shadow: 0 5px 20px rgba(0,0,0,0.3); z-index: 9999;">
  <form method="POST" enctype="multipart/form-data" style="padding: 20px;" id="appliForm">
    <!-- Step 1 -->
    <div class="form-step active" id="step1">
      <h2>Step 1: Student Info</h2>
      <button type="button"
        onclick="closeAppliModal()"
        style="position:absolute;top:10px;right:10px;background:#e54848;color:#fff;border:none;border-radius:4px;padding:4px 8px;cursor:pointer">
  ✕
</button>

      <input type="hidden" name="room_id" id="modalRoomId">
      <div class="form-group"><label>First Name</label><input type="text" name="first_name" required></div>
      <div class="form-group"><label>Middle Name</label><input type="text" name="middle_name"></div>
      <div class="form-group"><label>Last Name</label><input type="text" name="last_name" required></div>
      <div class="form-group"><label>Birthday</label><input type="date" name="birthday" required></div>
      <div class="form-group"><label>Age</label><input type="text" name="age" required></div>
      <div class="form-group"><label>Course</label><input type="text" name="course"></div>
      <div class="form-group"><label>Year & Section</label><input type="text" name="year_sec"></div>
      <div class="form-nav">
        <button type="button" onclick="nextStep()">Next →</button>
      </div>
    </div>

    <!-- Step 2 -->
    <div class="form-step" id="step2" style="display: none;">
      <h2>Step 2: Address & Photos</h2>
      <div class="form-group"><label>Street</label><input type="text" name="street"></div>
      <div class="form-group"><label>Barangay</label><input type="text" name="barangay"></div>
      <div class="form-group"><label>City</label><input type="text" name="city"></div>
      <div class="form-group"><label>Province</label><input type="text" name="province"></div>
      <div class="form-group"><label>ID Photo</label><input type="file" name="appli_req_img_1" required></div>
      <div class="form-group"><label>Photo Holding ID</label><input type="file" name="appli_req_img_2" required></div>
      <div class="form-nav">
        <button type="button" onclick="prevStep()">← Back</button>
        <button type="submit" name="submit_appli">Submit</button>
        
      </div>
    </div>
  </form>
</dialog>


</body>
</html>

<style>
  .form-group {
    display: flex;
    flex-direction: column;
    margin-bottom: 12px;
  }

  input[type="text"], input[type="date"], input[type="file"] {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
  }

  .form-nav {
    margin-top: 15px;
    display: flex;
    justify-content: space-between;
  }

  @media (max-width: 600px) {
    dialog {
      width: 95% !important;
    }
  }
</style>

<script>
  const dialog = document.getElementById('appliModal');
  let currentStep = 1;

  function showStep(step) {
    document.querySelectorAll('.form-step').forEach(el => el.style.display = 'none');
    document.getElementById('step' + step).style.display = 'block';
  }

  function nextStep() {
    currentStep++;
    showStep(currentStep);
  }

  function prevStep() {
    currentStep--;
    showStep(currentStep);
  }

  function openAppliModal(roomId) {
    document.getElementById('modalRoomId').value = roomId;

    /* open the dialog only if it is not already open */
    if (!dialog.open) {
      dialog.showModal();
      document.body.style.overflow = 'hidden';   // lock page scroll
    }

    currentStep = 1;
    showStep(currentStep);
  }

  function closeAppliModal() {
    dialog.close();                              // REALLY closes it
    document.body.style.overflow = '';           // restore scroll
  }

  /* safety net — if user hits ESC or clicks <dialog>'s x */
  dialog.addEventListener('close', () => {
    document.body.style.overflow = '';
  });
</script>


<style>

    .landpage_header{
    background-color: white;
  }

  .landpage_navs{
    margin-bottom: 20px;
  }
    body{
        background-color: #dcd8c4;
    }
    .grid{
        display: grid;
        grid-template-columns: 40% 59%;
        gap: 10px;
    }

      .viewhouse_cont{
        
        width: 70%;
        margin: auto;
       
       
        
        }

        .viewhouse_main_img {
  background-color: white;
  padding: 10px;
  width: 100%;
  max-width: 500px;
  margin: auto;
  box-sizing: border-box;
}

.viewhouse_main_img img {
  width: 100%;
  height: auto;
  display: block;
  object-fit: contain;
  border-radius: 8px;
}

/* Portrait-specific style */
.viewhouse_main_img img.portrait {
  max-height: 320px;
  width: auto;
  margin: 0 auto;
  display: block;
}



    .viewhouse_hero_details{
        background-color: white;
        
        padding: 10px;
       
        padding-left: 30px;
    }

    .details{
            
             
             padding: 20px;
        }

        .hero2{
            display: flex;
            gap: 20px;
            
            width: 100%;
        }

        .bhouse_amenities{
            display: flex;
            gap: 10px;
            
        }

        .hero{
            display: flex;
            
        gap: 20px;
        }

        .bhouse_amenities p{
            font-size: 13px;
        }
        .stars{
            display: flex;
            align-items: center;
        }
        .rat_rev_bor{
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: -30px;
        }

        .rat_rev_bor h2{
            font-size: 18px;
        }

        .rat_rev_bor h1{
            font-size: 13px;
        }

        .rat_rev_bor p{
            font-size: 12px;
        }
</style>