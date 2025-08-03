
<?php

include("../assets/web_header.php");
include("../assets/includes/landpage/view_bhouse_php.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
   <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
    rel="stylesheet"
/>
<script>
function checkLogin(isLoggedIn) {
  if (!isLoggedIn) {
    showLoginModal();
    return false;
  }
  return true;
}
</script>

  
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

        <style>
          .parts3 button{
            width: 150px;
            padding: 10px;
          }
        </style>
        
        <div class="amotcomt">
          <h4 style="background-color: white;padding:10px;">Other Images <?php echo $is_logged_in; ?></h4>
            <div class="slider-container">

             <?php if (!empty($otherImages)): ?>
                
            <button class="slide-btn left" onclick="slideImages(-1)">&#8249;</button>
             <?php else: ?>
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

            <style>
              #slider img{
                width: 120px;
              }
            </style>
            <?php if (!empty($otherImages)): ?>
            <button class="slide-btn right" onclick="slideImages(1)">&#8250;</button>
            <?php else: ?>
              <?php endif; ?>
            </div>

            <h4 style="background-color: white;padding:10px;">Permits</h4>

            <div class="permits" style="display: flex; gap:20px;">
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
             
            <div class="details" style="background-color: white;">
                <h1>Boarding house Description</h1>
                <p style="margin-bottom: 20px;"><?= htmlspecialchars($row['description']) ?></p>
                <?php 
                
               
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
            $resultss = $stmtsss->get_result();
            ?>

            <?php if ($resultss->num_rows > 0): ?>
                
      <a href="bhouse_room_view.php?bh_id=<?= $bh_id ?>"
        onclick="return checkLogin(<?= $is_logged_in ? 'true' : 'false' ?>);" style="background-color:#1E90FF;color:white;padding:10px;text-decoration:none;margin-top:20px;">
        View Rooms: <?= $resultss->num_rows ?>
      </a>

      <?php else: ?>
        <p style="background-color: orange; width:160px;padding:10px;"><i class="ri-close-circle-line"></i> No rooms Available</p>
        <?php endif;?>
            </div>


            



<!-- MODAL -->
<div class="modal-backdrop" id="loginModal" style="display:none;">
  <div class="modal-box">
    <div class="header">
      <p><i class="ri-error-warning-line"></i> Message</p>
      <hr>
    </div>
    <h3>⚠️ Please log in to view the Available Rooms.</h3>
    <div class="modal-buttons">
      <button class="cancel-btn" id="cancelBtn">Cancel</button>
      <button class="login-btn" id="loginBtn">Log In</button>
    </div>
  </div>
</div>

<!-- JAVASCRIPT -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const modal = document.getElementById("loginModal");
  const cancelBtn = document.getElementById("cancelBtn");
  const loginBtn = document.getElementById("loginBtn");

  if (cancelBtn) {
    cancelBtn.onclick = function () {
      modal.style.display = "none";
    };
  }

  if (loginBtn) {
    loginBtn.onclick = function () {
      window.location.href = "store_redirect.php?return_url=" + encodeURIComponent(window.location.href);
    };
  }
});

function showLoginModal() {
  document.getElementById("loginModal").style.display = "flex";
}
</script>


<style>
    /* Modal background */
    .modal-backdrop {
      display: none;
      position: fixed;
      top: 0; left: 0;
      width: 100vw; height: 100vh;
      background: rgba(0, 0, 0, 0.5);
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }

    .modal-box {
      background-color: white;
      padding: 10px;
    }

    .modal-box h3 {
      margin-top: 0;
      font-size: 18px;
    }

    .modal-buttons {
      margin-top: 20px;
      display: flex;
      justify-content: end;
      gap: 10px;
    }

    .modal-buttons button {
      padding: 8px 14px;
      border: none;
      border-radius: 6px;
      font-weight: bold;
      cursor: pointer;
    }

    .cancel-btn {
      background: #ccc;
      color: #333;
    }

    .login-btn {
      background: #007bff;
      color: white;
    }

    .modal-backdrop.show {
      display: flex;
    }
  </style>

            

            <div class="other_detailss">
              
              <h4 style="background-color: limegreen;padding:10px;">Other Details</h4>
              <div class="list-details">
                 <p>Location: <?= htmlspecialchars($row['location']) ?></p>
           
                 <p>House type: <?= htmlspecialchars($row['bh_type']) ?></p>
                 <p>Boarders for: <?= htmlspecialchars($row['boarding_for']) ?></p>
                 <p>Rooms: <?= htmlspecialchars($row['num_of_rooms']) ?></p>
                 <p>Phone: <?= htmlspecialchars($row['phone']) ?></p>
         
              </div>
           
             
            </div>

<style>
  .other_details p{
    
    padding-left: 10px;
  }
  .list-details{
    background-color: white;
   padding-top: 5px;
    
  }

  .list-details p{
    
    padding-left: 10px;
    border-bottom: solid 1px lightgray;
  }
</style>
        
        
       

       
       
        
    </div>

   
    <style>
      

      .grid{
        display: grid;
        grid-template-columns: 40% 59%;
        gap: 10px;
      }

      .permits img{
        height: 100px;
        
      }

      .permits
      {
        margin-top: 5px;
        padding: 10px;
        background-color: white;
        overflow: scroll;
      }



      

      .viewhouse_cont{
        
        width: 70%;
        margin: auto;
       
       
        
    }
        .hero2{
            margin-top: 20px;
        }
        .image-slider{
            
            height: 100px;
            
             padding: 10px;
             
            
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

    <div class="viewer" id="imageViewer">
    <span class="close-btn" onclick="closeViewer()">×</span>
    <img id="viewerImg" src="" alt="Full View">
    </div>

</body>
</html>

<style>
    .viewer {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0,0,0,0.9);
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 999;
      visibility: hidden;
      opacity: 0;
      transition: opacity 0.3s ease;
    }

    .viewer.active {
      visibility: visible;
      opacity: 1;
    }

    .viewer img {
      max-width: 90%;
      max-height: 90%;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(255,255,255,0.5);
    }

    .close-btn {
      position: absolute;
      top: 20px;
      right: 20px;
      font-size: 32px;
      color: white;
      cursor: pointer;
      user-select: none;
    }
</style>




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
        padding-left: 20px;
    }

    @media (max-width: 1190px) {
      .viewhouse_cont{
        width: 90%;
      }

    }

    @media (max-width: 768px) {
      .grid{
        grid-template-columns: 100%;
      }

      .viewhouse_cont{
        width: 90%;
      }




      
    }


    @media (max-width: 360px){

    }

    @media only screen and (max-width: 550px) {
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
            font-size: 11px;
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
            font-size: 13px;
        }

        .parts3 button{
            width: 100px;
            padding: 5px;
          }

        }
</style>

<script>
   const mainImg = document.getElementById("mainImg");

  if (mainImg.complete) {
    // Image is already loaded
    checkOrientation();
  } else {
    // Wait for image to load
    mainImg.onload = checkOrientation;
  }

  function checkOrientation() {
    mainImg.classList.remove("portrait"); // Reset in case of reuse
    if (mainImg.naturalHeight > mainImg.naturalWidth) {
      mainImg.classList.add("portrait");
    }
  }
</script>

<script>
    
    const viewer = document.getElementById('imageViewer');
    const viewerImg = document.getElementById('viewerImg');

    mainImg.addEventListener('click', () => {
      viewerImg.src = mainImg.src;
      viewer.classList.add('active');
    });

    function closeViewer() {
      viewer.classList.remove('active');
      viewerImg.src = '';
    }

    viewer.addEventListener('click', (e) => {
      if (e.target === viewer || e.target === viewerImg) {
        closeViewer();
      }
    });

    

    const otherimages = document.querySelectorAll('.image-slider img');

    otherimages.forEach(img => {
      img.addEventListener('click', () => {
        viewerImg.src = img.src;
        viewer.classList.add('active');
      });
    });

    document.querySelectorAll('.clickable-permit').forEach(img => {
  img.addEventListener('click', () => {
    viewerImg.src = img.src;
    viewer.classList.add('active');
  });
});

  </script>

  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
    }

    .slider-container {
      position: relative;
      
      
      overflow: hidden;
      display: flex;
      align-items: center;
      background: #f5f5f5;
     
      padding: 10px 0;
      background-color: white;
      
      height: 100px;
    }

    .image-slider {
      display: flex;
      overflow-x: auto;
      scroll-behavior: smooth;
      scrollbar-width: none; /* Firefox */
    }

    .image-slider::-webkit-scrollbar {
      display: none; /* Chrome, Safari */
    }

    .image-slider img {
      flex: 0 0 auto;
      width: 25%; /* 4 images per row */
      height: 100px;
      object-fit: cover;
      padding: 0 5px;
      box-sizing: border-box;
      border-radius: 8px;
    }

    .slide-btn {
      background-color: #fff;
      border: 1px solid #ccc;
      border-radius: 50%;
      font-size: 18px;
      width: 35px;
      height: 35px;
      cursor: pointer;
      position: absolute;
      z-index: 1;
      top: 50%;
      transform: translateY(-50%);
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      transition: background 0.2s ease;
    }

    .slide-btn:hover {
      background: #e0e0e0;
    }

    .slide-btn.left {
      left: 5px;
    }

    .slide-btn.right {
      right: 5px;
    }
  </style>




<script>
function slideImages(direction) {
  const slider = document.getElementById("slider");
  const scrollAmount = slider.clientWidth; // scroll by full visible area
  slider.scrollLeft += direction * scrollAmount;
}
</script>


