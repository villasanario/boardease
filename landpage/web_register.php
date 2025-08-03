<?php 

include("../assets/web_header.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="divs">
        <div class="create-account-container">
        <form method="POST">
            <h1>Create Your Account</h1>
            <div class="two-column-input">
                <input type="text" placeholder="First Name" name="f_name" > <input type="text" placeholder="Last Name" name="l_name">
            </div>
            <div class="one-column-inputs" style="position:relative;">
                <input type="email" placeholder="Email Address" name="in_username"> <br>
            <input type="password" placeholder="Password" name="in_password"> <br>
            <input type="password" placeholder="Confirm Password" name="confirm_pass"><br>
            <p style="margin-top:20px;">Register As</p>
            <select name="select-role" id="">
                <option value="user">User</option>
                <option value="landlord">Landlord</option>
            </select>

            <p style="font-size: 18px;margin-top:10px;line-height:30px">This site is protected by reCAPTHCA and the Google Privacy Policy and Terms of Service apply</p>
            
            </div>

            <div class="agree">
<input type="checkbox" > <p>I agree to the Terms Of Use and Privacy Statement of CHMSU Boardease</p>
            </div>

            <input type="submit" name="sign-up" value="Create Account" style="margin-top:20px;background-color:orange" id="btns">

            
            

        </form>
    </div>
    </div>
</body>
</html>

<script>
  const password = document.querySelector('input[name="in_password"]');
  const confirm = document.querySelector('input[name="confirm_pass"]');

  const warning = document.createElement('p');
  warning.style.color = 'red';
  warning.style.marginTop = '5px';
  warning.style.fontSize = '14px';
  confirm.parentNode.insertBefore(warning, confirm.nextSibling);

  function checkMatch() {
    if (confirm.value === "") {
      warning.textContent = "";
    } else if (confirm.value !== password.value) {
      warning.textContent = "Passwords do not match";
    } else {
      warning.textContent = "";
    }
  }

  password.addEventListener('input', checkMatch);
  confirm.addEventListener('input', checkMatch);
</script>


<?php
// session_start(); // Uncomment if needed for session management

// Function to generate a secure custom user_id
function generateUserId(int $bytesLength = 12): string {
    $random = random_bytes($bytesLength);
    return rtrim(strtr(base64_encode($random), '+/', '-_'), '=');
}

// DB config
$host = "localhost";
$user = "root";
$pass = "";
$db = "boarding_house_finder";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (isset($_POST['sign-up'])) {
    // Get and sanitize input
    $f_name = trim($_POST['f_name']);
    $l_name = trim($_POST['l_name']);
    $email = trim($_POST['in_username']);
    $password = $_POST['in_password'];
    $confirm_pass = $_POST['confirm_pass'];
    $role = $_POST['select-role'];

    // Basic input validation
    if (empty($f_name) || empty($l_name) || empty($email) || empty($password) || empty($confirm_pass) || empty($role)) {
        echo "<script>alert('Please fill out all fields.');</script>";
    } elseif ($password !== $confirm_pass) {
        echo "<script>alert('Passwords do not match.');</script>";
    } else {
        // Proceed with registration
        $user_id = generateUserId();
        $hashed_pass = password_hash($password, PASSWORD_DEFAULT); // Secure hashing
        $created_at = date('Y-m-d H:i:s');

        // Insert into users table
        $stmt_user = $conn->prepare("INSERT INTO users (user_id, username, email, password, role, created_at) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt_user->bind_param("ssssss", $user_id, $email, $email, $hashed_pass, $role, $created_at);

        if ($stmt_user->execute()) {
            // Insert into user_details (no tenant_id)
            $stmt_details = $conn->prepare("INSERT INTO user_details (user_id, first_name, last_name) VALUES (?, ?, ?)");
            $stmt_details->bind_param("sss", $user_id, $f_name, $l_name);

            if ($stmt_details->execute()) {
                // Insert into user_status table
                $status = 'not';
                $stmt_status = $conn->prepare("INSERT INTO user_status (user_id, complete_profile) VALUES (?, ?)");
                $stmt_status->bind_param("ss", $user_id, $status);

                if ($stmt_status->execute()) {
                    echo "<script>alert('✅ Registration successful! You can now log in.');</script>";
                } else {
                    $error = htmlspecialchars($stmt_status->error);
                    echo "<script>alert('❌ Failed to insert user status: $error');</script>";
                }

                $stmt_status->close();
            } else {
                $error = htmlspecialchars($stmt_details->error);
                echo "<script>alert('❌ Failed to insert user details: $error');</script>";
            }

            $stmt_details->close();
        } else {
            $error = htmlspecialchars($stmt_user->error);
            echo "<script>alert('❌ Failed to register user: $error');</script>";
        }

        $stmt_user->close();
    }
}

$conn->close();
?>


<style>

    #btns{
        width:200px;
       color:white;
        font-size: 18px;
        height: 40px;
        text-align: center;
        border: solid 1px lightgray;
        cursor: pointer;
    }

    .agree{
        margin-top: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .divs{
        width: 100%;
        background-color: lightgray;
        color: gray;
        
    }

    .create-account-container{
        max-width: 600px;
        
        margin:auto;
        padding: 10px;
    }

    .create-account-container input, select{
        font-size: 18px;
    }

    .create-account-container input:focus {
    outline: none;
    border: 1px solid gray;
}

    .divs h1{
        margin-top:20px;
        color:gray;
    }

    .two-column-input input{
        width: 46%;
        height: 40px;
        border: solid 1px gray;
        border-radius: 5px;
        margin-right: 5px;
        margin-top: 20px;
        padding-left: 10px;
    }

    .one-column-inputs input{
        width: 96%;
        height: 40px;
        border: solid 1px gray;
      
        border-radius: 5px;
        margin-right: 5px;
        margin-top: 15px;
        padding-left: 10px;
    }

    .one-column-inputs select{
        border:none;
        color:gray;
        width: 98%;
        border: solid 1px gray; 
        padding-left: 10px;
        height: 45px;
        margin-top: 10px;
    }








</style>