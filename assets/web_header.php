<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.5.0/fonts/remixicon.css"
    rel="stylesheet"
/>
    <link rel="icon" href="../assets/images/chmsulogo.png" type="image/png">

    <style>
        *{
          
            font-family: 'Roboto', sans-serif;
        }
        .landpage_header{
            display:flex;
            align-items:center;
            padding:10px;
            gap:40px;
            justify-content:center;
            margin: 0;

        }

        
        .landpage_header img{
            height:100px;
            margin: 0;
        }

        .landpage_navs{
            background-color:green;
            padding:15px;
            margin: 0;
            
           
            
            
            
        }

        .landpage_navs ul{
            display:flex;
            list-style:none;
           margin: 0;
            justify-content:center;
            align-items:center;
        }

        .landpage_navs ul li a{
            text-decoration:none;
            color:white;
            margin-right:20px;
            font-size:20px;
           
        }

        @media only screen and (max-width: 700px) {
            .landpage_header h1{
                font-size:25px;
            }
            .landpage_header img{
                height:80px;
            }
            .landpage_header{
                gap:20px;
            }
        }

        @media only screen and (max-width: 600px) {
            .landpage_header h1{
                font-size:20px;
            }
            .landpage_header img{
                height:70px;
            }
        }

        @media only screen and (max-width: 550px) {

        }


        @media only screen and (max-width: 450px) {
            .landpage_header h1{
                font-size:15px;
            }
            .landpage_header img{
                height:50px;
            }
            .landpage_navs{
                padding:10px;
            }
            .landpage_navs ul li a{
                font-size:14px;
            }
        }

        @media only screen and (max-width: 380px) {
            .landpage_header h1{
                font-size:12px;
            }
            .landpage_header img{
                height:42px;
            }
            .landpage_navs{
                padding:5px;
            }
            .landpage_navs ul li a{
                font-size:12px;
            }
        }
    </style>
</head>
<?php session_start(); ?>
<body>
    <div class="landpage_header">
        <img src="../assets/images/chmsulogo.png" alt="CHMSU Logo">
        <h1>Carlos Hilado Memorial State University <br> BOARDING HOUSE FINDER</h1>
    </div>
    <div class="landpage_navs">
        <?php if(isset($_SESSION['user_id'])): ?>
            <ul >
                <li style="margin-left: auto;"><a href="web_homepage.php">Home</a></li>
                <li><a href="web_about.php">About</a></li>
                <li><a href="bhouse_catalog.php">Boarding Houses</a></li>
               
                <div class="user-profile" onclick="toggleUserMenu()" style="margin-left: auto;">
                <img src="../assets/profile-picture.png" alt="User" class="user-img">
                <span class="username">Rio</span>
                <div class="user-dropdown" id="userDropdown">
                    <a href="profile.php">👤 Profile</a>
                    <a href="settings.php">⚙️ Settings</a>
                    <a href="#" onclick="confirmLogout(event)">🚪 Logout</a>
                </div>
                </div>

            </ul>
        <?php else: ?>
            <ul>
                <li><a href="web_homepage.php">Home</a></li>
                <li><a href="web_about.php">About</a></li>
                <li><a href="bhouse_catalog.php">Boarding Houses</a></li>
                <li><a href="web_login.php">Login</a></li>
            </ul>
        <?php endif; ?>
    </div>
   

    <dialog id="logoutConfirm">
      <form method="dialog">
        <p>Are you sure you want to logout?</p>
        <menu style="display: flex; justify-content: flex-end; gap: 10px;">
          <button value="cancel">Cancel</button>
          <button onclick="window.location.href='web_logout.php'" style="background: red; color: white;">Logout</button>
        </menu>
      </form>
    </dialog>


</body>
</html>

<style>
  dialog#logoutConfirm {
    border: none;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    font-family: sans-serif;
  }

  dialog#logoutConfirm button {
    padding: 6px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
  }

  dialog#logoutConfirm button[value="cancel"] {
    background: #ddd;
  }
</style>


<script>
  function confirmLogout(e) {
    e.preventDefault(); // prevent the default link behavior
    document.getElementById("logoutConfirm").showModal();
  }
</script>

<style>
.user-profile {
  position: relative;
  display: flex;
  align-items: center;
  cursor: pointer;
  gap: 8px;
  

  
  border-radius: 6px;
  transition: background-color 0.3s;
}

.user-img {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  object-fit: cover;
}
.username {
  font-weight: 500;
  font-size: 14px;
  color: white;
}

.user-dropdown {
  position: absolute;
  top: 110%;
  right: 0;
  background-color: white;
  border: 1px solid #ccc;
  border-radius: 6px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  padding: 10px 0;
  display: none;
  flex-direction: column;
  min-width: 150px;
  z-index: 1000;
}
.user-dropdown a {
  padding: 8px 16px;
  text-decoration: none;
  color: #333;
  font-size: 14px;
  display: block;
}

</style>

<script>
function toggleUserMenu() {
  const dropdown = document.getElementById('userDropdown');
  dropdown.style.display = dropdown.style.display === 'flex' ? 'none' : 'flex';
}

// Optional: Close menu if clicked outside
window.addEventListener('click', function (e) {
  const profile = document.querySelector('.user-profile');
  const dropdown = document.getElementById('userDropdown');
  if (!profile.contains(e.target)) {
    dropdown.style.display = 'none';
  }
});
</script>
