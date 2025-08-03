<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

$users = [
    ["id"=>23, "name"=>"rio", "hobby"=>"sleep"],
    ["id"=>24, "name"=>"winzy", "hobby"=>"ml"],
    ["id"=>26, "name"=>"jhelyn", "hobby"=>"bebetime"],
];


?>
    <style>
  #backdrop {
    position: fixed;
    top: 0; left: 0;
    width: 100vw; height: 100vh;
    background: rgba(0, 0, 0, 0.6);
    z-index: 999;
  }

  dialog {
    position: absolute;
    top: 40%;
    z-index: 1000;
    padding: 1.5rem;
    border: none;
    border-radius: 8px;
    background: white;
    box-shadow: 0 8px 24px rgba(0,0,0,0.2);
  }
</style>

<input type="file" id="imageInput" accept="image/*">
<br>
<img id="preview" src="" alt="Image Preview" style="max-width: 200px; margin-top: 10px; display: none;">
<script>
document.getElementById('imageInput').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('preview');

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file); // Converts file to base64
    } else {
        preview.src = '';
        preview.style.display = 'none';
    }
});
</script>
<?php if (isset($_GET['user_id'])): ?>
  <a href="php_modal.php"><div id="backdrop"></div></a>
  

<?php endif; ?>

<?php if (isset($_GET['open'])): ?>
    <div>
      <h1>thsi is another div welcome you fucking ugly guy</h1>
    </div>
    <?php endif;?>

<a href="php_modal.php?user_id">View User Profile</a>
</body>
</html>

<style>
    table{
        border: 1px;
    }
</style>