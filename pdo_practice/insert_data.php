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
    <form method="post">
        <input type="text" name="inputed_username" placeholder="username">
        <input type="password" name="inputed_password" placeholder="password">
        <input type="submit" value="Save" name="form1">
    </form>

    <form method="post">
        <input type="text" name="inputed_username" placeholder="username">
        <input type="password" name="inputed_password" placeholder="password">
        <input type="submit" value="Save" name="form2">
    </form>
</body>
</html>


<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){
    if(isset($_POST['form1'])){
        $username = $_POST['inputed_username'];
        $password = sha1($_POST['inputed_username']);
        $gen_user_id = random_bytes(10);
        $user_id = bin2hex($gen_user_id);

        echo "dataget: " . "<BR>" . $username . "<br>" . $password . "<br>". $user_id;

        $sql = "INSERT INTO users (username ,password, user_id) VALUES (:username, :password, :user_id)";
        $stmt1 = $conn->prepare($sql);
        $stmt1->execute([
            ':username' => $username,
            ':password' => $password,
            ':user_id' => $user_id
        ]);

        echo "data inserted successfully";

    }
}

?>