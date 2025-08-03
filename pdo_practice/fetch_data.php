<?php 

include("../assets/connection/connection.php");




?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

    <div class="con">
        <?php
    
    $sql = "SELECT username, password FROM users";

$stmt = $conn->query($sql);

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    ?>
        <div class="cards">
            <p>Username: <?php echo htmlspecialchars($row['username'])  ?></p> 
            <p>Password: <?php echo htmlspecialchars($row['password'])  ?></p>
        </div>

        <?php }?>
    </div>
</body>
</html>

<style>
    .con {
        display:flex;
        border: solid 1px black;
        
        flex-wrap: wrap;
        margin: 0 auto;
        padding: 0;
  width: 100%;

    }

    .cards{
        border: solid 1px gray;
        flex-basis: 100px;
        margin-right:30px;
        margin-bottom:20px;

    }

    @media only screen and (max-width: 700px){
    .cards{
        width: 100px;
        background: red; /* Test color */
    }
}
</style>