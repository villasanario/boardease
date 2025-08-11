<?php
include("../includes/web_header.php");
include("../assets/includes/landpage/view_bhouse_php.php");

$bh_id = $_GET['bh_id'];
$lat = $lng = $title = '';
$is_saved = false;

if (isset($conns)) {
    // Fetch Map Data
    $stmt = $conns->prepare("SELECT lat, lng, title FROM markers WHERE fk_bh_id = ?");
    $stmt->bind_param("s", $bh_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row_marker = $result->fetch_assoc()) {
        $lat = $row_marker['lat'];
        $lng = $row_marker['lng'];
        $title = $row_marker['title'];
    }
    $stmt->close();

    // Check if the user has already saved this item
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        // Corrected bind_param to "is" (integer, string) assuming user_id is an integer
        $check_stmt = $conns->prepare("SELECT save_bhouse_id FROM save_bhouse WHERE user_id = ? AND bh_id = ?");
        $check_stmt->bind_param("ss", $user_id, $bh_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        if ($check_result->num_rows > 0) {
            $is_saved = true;
        }
        $check_stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boarding House Details</title>
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css" rel="stylesheet" />
</head>
<body>

    <div class="bh-container">
        <!-- Main Responsive Grid -->
        <div class="responsive-grid">

            <!-- Main Image -->
            <div class="grid-item item-image">
                <div class="bh-main-image-wrapper">
                    <?php if ($mainImage) : ?>
                        <img src="data:image/jpeg;base64,<?= base64_encode($mainImage) ?>" alt="Main BH Image" class="main-image clickable-img" id="mainImg">
                    <?php else : ?>
                        <div class="no-image-placeholder">No Image Available</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Header & Details -->
            <div class="grid-item item-details">
                <div class="bh-details-header">
                    <span class="bh-price">₱ <?= htmlspecialchars($row['price_range']) ?></span>
                    <h1 class="bh-name"><?= htmlspecialchars($row['bh_name']) ?></h1>
                    <div class="bh-ratings">
                        <span><strong>4.9</strong> ⭐⭐⭐⭐⭐</span> | <span><u>100</u> Ratings</span> | <span><u>124</u> Boarders</span>
                    </div>
                </div>

                <div class="bh-amenities">
                    <div class="amenity-col">
                        <p><?= $row['wifi'] === 'yes' ? '<i class="ri-checkbox-circle-fill"></i>' : '<i class="ri-close-circle-fill"></i>' ?> Free Wi-Fi</p>
                        <p><?= $row['aircon'] === 'yes' ? '<i class="ri-checkbox-circle-fill"></i>' : '<i class="ri-close-circle-fill"></i>' ?> Air Conditioning</p>
                        <p><?= $row['electricity'] === 'yes' ? '<i class="ri-checkbox-circle-fill"></i>' : '<i class="ri-close-circle-fill"></i>' ?> Elictricity</p>
                        <p><?= $row['fan'] === 'yes' ? '<i class="ri-checkbox-circle-fill"></i>' : '<i class="ri-close-circle-fill"></i>' ?> Fan</p>
                    </div>
                    <div class="amenity-col">
                        <p><?= $row['washing_machine'] === 'yes' ? '<i class="ri-checkbox-circle-fill"></i>' : '<i class="ri-close-circle-fill"></i>' ?> Laundry Area</p>
                        <p><?= $row['water'] === 'yes' ? '<i class="ri-checkbox-circle-fill"></i>' : '<i class="ri-close-circle-fill"></i>' ?> Water Supply Included</p>
                        <p><?= $row['stove'] === 'yes' ? '<i class="ri-checkbox-circle-fill"></i>' : '<i class="ri-close-circle-fill"></i>' ?> Kitchen Access</p>
                        <p><i class="ri-checkbox-circle-fill"></i> Pet Friendly</p>
                    </div>
                </div>

                <div class="bh-actions">
                    <button id="saveBtn" class="save-btn" data-bh-id="<?= $bh_id; ?>" <?= $is_saved ? 'disabled' : '' ?>>
                        <?= $is_saved ? 'Saved' : 'Save' ?>
                    </button>
                    <?php
                    $room_count = 0;
                    if (isset($conns)) {
                        $stmt_rooms = $conns->prepare("SELECT COUNT(DISTINCT r.room_id) as count FROM rooms r WHERE r.bh_id = ? AND r.room_availability = 'available'");
                        $stmt_rooms->bind_param("s", $bh_id);
                        $stmt_rooms->execute();
                        $room_count = $stmt_rooms->get_result()->fetch_assoc()['count'];
                    }
                    ?>
                    <?php if ($room_count > 0) : ?>
                        <!-- MODIFICATION: Added id="viewRoomsBtn" to the link -->
                        <a href="bhouse_room_view.php?bh_id=<?= $bh_id ?>" id="viewRoomsBtn" class="view-rooms-btn">View Rooms (<?= $room_count ?>)</a>
                    <?php else : ?>
                        <span class="no-rooms-btn"><i class="ri-close-circle-line"></i> No rooms Available</span>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Description, Other Images, Permits, Other Details, Map, Geolocation... -->
            <!-- The rest of your HTML remains exactly the same as before -->

            <!-- Description -->
            <div class="grid-item item-description bh-section">
                 <h2>Boarding house Description</h2>
                 <p><?= htmlspecialchars($row['description']) ?></p>
            </div>

            <!-- Other Images -->
            <div class="grid-item item-other-images bh-section">
                <h3>Other Images</h3>
                <div class="slider-container">
                    <?php if (!empty($otherImages)) : ?>
                        <div class="image-slider" id="slider">
                            <?php foreach ($otherImages as $img) : ?>
                                <img class="gallery-img clickable-img" src="data:image/jpeg;base64,<?= base64_encode($img) ?>" alt="Other Image">
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <p>No other images.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Permits -->
            <div class="grid-item item-permits bh-section">
                <h3>Permits</h3>
                <div class="permits-container">
                    <?php if ($row['business_permit']) : ?><img src="data:image/jpeg;base64,<?= base64_encode($row['business_permit']) ?>" class="clickable-img permit-img"><?php endif; ?>
                    <?php if ($row['sanitary_permit']) : ?><img src="data:image/jpeg;base64,<?= base64_encode($row['sanitary_permit']) ?>" class="clickable-img permit-img"><?php endif; ?>
                    <?php if ($row['fis_permit']) : ?><img src="data:image/jpeg;base64,<?= base64_encode($row['fis_permit']) ?>" class="clickable-img permit-img"><?php endif; ?>
                    <?php if (!$row['business_permit'] && !$row['sanitary_permit'] && !$row['fis_permit']) : ?><p>No permits available.</p><?php endif; ?>
                </div>
            </div>

            <!-- Other Details -->
            <div class="grid-item item-other-details bh-section">
                 <h3>Other Details</h3>
                <div class="list-details">
                    <p><strong>Location:</strong> <?= htmlspecialchars($row['location']) ?></p>
                    <p><strong>House type:</strong> <?= htmlspecialchars($row['bh_type']) ?></p>
                    <p><strong>Boarders for:</strong> <?= htmlspecialchars($row['boarding_for']) ?></p>
                    <div class="distance-info">
                        <strong>Distance and Walktime:</strong>
                        <p id="chmsu-info">Calculating...</p>
                        <p id="ceres-info">Calculating...</p>
                    </div>
                </div>
            </div>

            <!-- Map -->
            <div class="grid-item item-map">
                <div id="mapsss"></div>
            </div>

            <!-- Geolocation Button -->
            <div class="grid-item item-geolocation">
                 <form method="POST" action="../asdasa.php" style="margin-top: 10px;">
                    <input type="hidden" name="lat" value="<?= htmlspecialchars($lat); ?>">
                    <input type="hidden" name="lng" value="<?= htmlspecialchars($lng); ?>">
                    <input type="hidden" name="title" value="<?= htmlspecialchars($title); ?>">
                    <button type="submit" class="save-btn">Use Geolocation</button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODALS -->
    <div class="modal-backdrop" id="loginModal"><div class="modal-content"><h3><i class="ri-error-warning-line"></i> Please log in to continue</h3><p>You need to be logged in to perform this action.</p><div class="modal-buttons"><button class="modal-btn cancel" id="cancelBtn">Cancel</button><button class="modal-btn login" id="loginBtn">Log In</button></div></div></div>
    <div id="imageViewer" class="viewer-backdrop"><span class="viewer-close" onclick="closeViewer()">&times;</span><img class="viewer-content" id="viewerImg"></div>

    <!-- ALL JAVASCRIPT -->
    <script>
        const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;

        function showLoginModal() { document.getElementById("loginModal").style.display = "flex"; }
        function closeViewer() { document.getElementById('imageViewer').style.display = "none"; }

        document.addEventListener("DOMContentLoaded", function() {
            // Modals
            const loginModal = document.getElementById("loginModal");
            document.getElementById("cancelBtn")?.addEventListener('click', () => loginModal.style.display = "none");
            document.getElementById("loginBtn")?.addEventListener('click', () => window.location.href = "store_redirect.php?return_url=" + encodeURIComponent(window.location.href));

            // Image viewer
            const viewer = document.getElementById('imageViewer');
            const viewerImg = document.getElementById('viewerImg');
            document.querySelectorAll('.clickable-img').forEach(img => {
                img.addEventListener('click', () => {
                    viewer.style.display = "block";
                    viewerImg.src = img.src;
                });
            });

            // AJAX Save Button
            const saveBtn = document.getElementById('saveBtn');
            saveBtn?.addEventListener('click', function(e) {
                e.preventDefault();
                if (!isLoggedIn) {
                    showLoginModal();
                    return;
                }
                
                this.disabled = true;
                this.textContent = 'Saving...';
                const bhId = this.dataset.bhId;

                fetch('save_data.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `bh_id=${bhId}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        this.textContent = 'Saved';
                    } else {
                        this.textContent = 'Save Failed';
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    this.textContent = 'Error';
                });
            });

            // MODIFICATION: Added Event Listener for View Rooms button
            const viewRoomsBtn = document.getElementById('viewRoomsBtn');
            viewRoomsBtn?.addEventListener('click', function(e) {
                if (!isLoggedIn) {
                    // Prevent the link from being followed
                    e.preventDefault(); 
                    // Show the login modal instead
                    showLoginModal();
                }
                // If the user is logged in, the link will work as normal.
            });
        });
    </script>
    
    <!-- GOOGLE MAPS SCRIPT and CSS STYLES remain the same -->
    <script>
       function initMap() {
            const lat = <?= !empty($lat) ? $lat : 0; ?>;
            const lng = <?= !empty($lng) ? $lng : 0; ?>;
            const title = "<?= htmlspecialchars($title) ?>";
            const mapDiv = document.getElementById("mapsss");
            if (!mapDiv || lat === 0 && lng === 0) {
                if(mapDiv) mapDiv.innerHTML = '<p>Map location not available.</p>';
                return;
            }
            const origin = { lat, lng };
            const map = new google.maps.Map(mapDiv, { center: origin, zoom: 15 });
            new google.maps.Marker({ position: origin, map: map, title: title });
            const directionsService = new google.maps.DirectionsService();
            const chmsu = { lat: 10.174062, lng: 122.856091, title: "CHMSU" };
            const ceresTerminal = { lat: 10.194668, lng: 122.863132, title: "Binalbagan Ceres Terminal" };
            calculateRoute(directionsService, origin, chmsu, 'chmsu-info');
            calculateRoute(directionsService, origin, ceresTerminal, 'ceres-info');
        }
        function calculateRoute(service, origin, dest, elementId) {
            service.route({
                origin: origin,
                destination: dest,
                travelMode: google.maps.TravelMode.WALKING
            }, (result, status) => {
                const el = document.getElementById(elementId);
                if (status === "OK" && el) {
                    el.innerHTML = `<strong>${dest.title}:</strong> ${result.routes[0].legs[0].distance.text}, ${result.routes[0].legs[0].duration.text}`;
                } else if(el) {
                    el.innerHTML = `<strong>${dest.title}:</strong> Route not found.`;
                }
            });
        }
    </script>
    <script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyB0e_-EFJUTHB8OZcPC_xvzktLGsnMPA5g&callback=initMap"></script>
    
    <style>
        /* All your CSS styles remain unchanged here */
        :root {
            --primary-color: orangered; --secondary-color: #F2F2F2;
            --text-dark: #333; --text-light: #555; --border-color: #E0E0E0;
            --background-color: #FAFAFA; --white-color: #FFFFFF;
            --green-check: #28a745; --blue-button: #1E90FF; --orange-button: orange;
        }
        body { font-family: system-ui, sans-serif; margin: 0; background-color: var(--background-color); }
        .bh-container { max-width: 1400px; margin: 20px auto; padding: 15px; }
        .responsive-grid {
            display: grid;
            gap: 20px;
            grid-template-columns: 1fr;
            grid-template-areas:
                "image" "details" "description" "other-images"
                "permits" "other-details" "map" "geolocation";
        }
        @media (min-width: 992px) {
            .responsive-grid {
                grid-template-columns: 1fr 1fr;
                grid-template-areas:
                    "image details" "image description" "other-images description"
                    "permits other-details" "map other-details" "map geolocation";
                gap: 30px;
            }
        }
        .item-image { grid-area: image; } .item-details { grid-area: details; }
        .item-description { grid-area: description; } .item-other-images { grid-area: other-images; }
        .item-permits { grid-area: permits; } .item-other-details { grid-area: other-details; }
        .item-map { grid-area: map; } .item-geolocation { grid-area: geolocation; }
        .grid-item { background-color: var(--white-color); border-radius: 8px; border: 1px solid var(--border-color); padding: 20px; }
        .item-image { padding: 0; }
        .bh-main-image-wrapper { width: 100%; height: 100%; min-height: 250px; border-radius: 8px 8px 0 0; overflow: hidden; }
        @media (min-width: 992px) { .bh-main-image-wrapper { border-radius: 8px; } }
        .main-image { width: 100%; height: 100%; object-fit: cover; }
        .bh-price { display: inline-block; color: var(--primary-color); background-color: var(--secondary-color); padding: 8px 12px; font-size: 1.5rem; font-weight: bold; border-radius: 4px; }
        .bh-name { font-size: 2.2rem; margin: 15px 0; }
        .bh-ratings { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; color: var(--text-light); }
        .bh-amenities { display: flex; gap: 20px; margin-top: 15px; }
        .amenity-col { flex: 1; }
        .bh-amenities p { margin: 8px 0; display: flex; align-items: center; gap: 8px; }
        .bh-amenities i { color: var(--green-check); }
        .bh-actions { display: flex; gap: 10px; margin-top: 20px; flex-wrap: wrap; }
        .save-btn, .view-rooms-btn, .no-rooms-btn { padding: 10px 20px; border-radius: 4px; text-decoration: none; font-weight: bold; border: 1px solid var(--border-color); }
        .save-btn { background-color: var(--white-color); cursor: pointer; }
        .save-btn:disabled { background-color: var(--secondary-color); color: var(--text-light); cursor: not-allowed; }
        .view-rooms-btn { background-color: var(--blue-button); color: var(--white-color); border-color: var(--blue-button); }
        .no-rooms-btn { background-color: var(--orange-button); color: var(--white-color); border-color: var(--orange-button); }
        .bh-section h2, .bh-section h3 { margin: 0 0 15px 0; }
        .slider-container { position: relative; }
        .image-slider { display: flex; gap: 10px; overflow-x: auto; padding-bottom: 10px; scrollbar-width: none; -ms-overflow-style: none; }
        .image-slider::-webkit-scrollbar { display: none; }
        .gallery-img, .permit-img { width: 120px; height: 90px; object-fit: cover; border-radius: 4px; cursor: pointer; border: 1px solid var(--border-color); flex-shrink: 0; }
        .permits-container { display: flex; flex-wrap: wrap; gap: 10px; }
        #mapsss { width: 100%; height: 100%; min-height: 350px; border-radius: 8px; }
        .modal-backdrop, .viewer-backdrop { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 1000; display: none; justify-content: center; align-items: center; padding: 15px; }
        .modal-content { background: var(--white-color); padding: 25px; border-radius: 8px; max-width: 400px; text-align: center; }
        .modal-buttons { display: flex; justify-content: center; gap: 15px; margin-top: 20px; }
        .modal-btn { padding: 10px 25px; border-radius: 5px; border: none; cursor: pointer; font-weight: bold; }
        .modal-btn.cancel { background-color: var(--secondary-color); }
        .modal-btn.login { background-color: var(--primary-color); color: var(--white-color); }
        .viewer-close { position: absolute; top: 20px; right: 35px; color: #f1f1f1; font-size: 40px; font-weight: bold; cursor: pointer; }
        .viewer-content { margin: auto; display: block; max-width: 90%; max-height: 85%; }
    </style>

</body>
</html>