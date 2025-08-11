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
    <link rel="stylesheet" href="../assets/styles/web_header.css">
    <link rel="icon" href="../assets/images/chmsulogo.png" type="image/png">

    <style>
        
    </style>
</head>
<?php include("../includes/db.php"); ?>
<?php session_start(); ?>
<body>
    <div class="landpage_header">
        <img src="../assets/images/chmsulogo.png" alt="CHMSU Logo">
        <h1>Carlos Hilado Memorial State University <br> BOARDING HOUSE FINDER</h1>
    </div>
    <div class="landpage_navs">
        <?php include("../includes/landpage_navs.php"); ?>
    </div>

   <?php
   include("../includes/logout_prompt_dialog.php");
   ?>




</body>
</html>

<style>
  
</style>


<script>
  function confirmLogout(e) {
    e.preventDefault(); // prevent the default link behavior
    document.getElementById("logoutConfirm").showModal();
  }
</script>

<style>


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
