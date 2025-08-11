<?php 

include("../includes/web_header.php");




if (isset($_SESSION['user_id'])) {
    // If referer exists, go back to it; otherwise go to default
    $redirect = $_SERVER['HTTP_REFERER'] ?? 'web_home.php';

    echo "<script>window.location.href = '$redirect';</script>";
    exit();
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
    <div class="divs">
        <div class="login-container">
        <form method="POST">
            <h1>Sign In</h1>
            
            <input  placeholder="Email Address" name="username_inputed" required> <br>
            <input type="password" placeholder="Password" name="password_inputed" required> <br>
            <p id="forgot-pass"><a href="" >Forgot Password?</a></p> <br>
            <input type="submit" value="Login" name="btn">
            <p>Don't Have An Account Yet? <a href="web_register.php">Register Here</a></p>

        </form>
    </div>
    </div>

    <?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "boarding_house_finder";

$conns = new mysqli($host, $user, $pass, $db);

if ($conns->connect_error) {
    echo "<script>alert('Database connection error. Please try again later.');</script>";
    $conns = null;
}

if ($conns && isset($_POST['btn'])) {
    $userinput = trim($_POST['username_inputed']);
    $passinput_raw = $_POST['password_inputed'];

    if (empty($userinput)) {
        echo "<script>alert('Please Enter Email or Username')</script>";
    } elseif (empty($passinput_raw)) {
        echo "<script>alert('Please Enter Password')</script>";
    } else {
        $passinput_hashed = $passinput_raw;

        $stmt = $conns->prepare("SELECT user_id, username, email, password, role FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $userinput, $userinput);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $stored_password_hashed = $row['password'];

            if (password_verify($passinput_raw, $stored_password_hashed))
{
                session_regenerate_id(true);

                $_SESSION['user_id'] = $row['user_id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['role'] = $row['role'];

                $redirect_url = '';
                if (isset($_SESSION['redirect_after_login']) && !empty($_SESSION['redirect_after_login'])) {
                    $redirect_url = $_SESSION['redirect_after_login'];
                    unset($_SESSION['redirect_after_login']);
                }

                $destination_page = '';
                $login_message = 'Login Successfully';

                if ($row['role'] == "user") {
                    $destination_page = !empty($redirect_url) ? $redirect_url : 'web_homepage.php';
                    echo "<script>
                        alert('$login_message');
                        window.location.href = '$destination_page';
                    </script>";
                    exit;
                } elseif ($row['role'] == "landlord") {
                    $stmt_status = $conns->prepare("SELECT complete_profile, has_bh FROM user_status WHERE user_id = ?");
                    $stmt_status->bind_param("i", $row['user_id']);
                    $stmt_status->execute();
                    $status_result = $stmt_status->get_result();
                    $status_row = $status_result->fetch_assoc();

                    $_SESSION['profile_details'] = $status_row ? $status_row['complete_profile'] : 0;
                    $_SESSION['has_bh'] = $status_row ? $status_row['has_bh'] : 0;

                    $destination_page = '../landlord/landlord_starter.php';
                } elseif ($row['role'] == "admin") {
                    $destination_page = '../admin/admin_dashboard.php';
                } elseif ($row['role'] == "tenant") {
                    $destination_page = '../tenant/tenant_dashboard.php';
                }

                if (!empty($destination_page)) {
                    echo "<script>
                        alert('" . addslashes($login_message) . "');
                        window.location.href = '" . htmlspecialchars($destination_page, ENT_QUOTES, 'UTF-8') . "';
                    </script>";
                    exit();
                } else {
                    echo "<script>alert('Login role not recognized.');</script>";
                }
            } else {
                echo "<script>alert('Incorrect Password')</script>";
            }
        } else {
            echo "<script>alert('Username or Email Not Found')</script>";
        }

        $stmt->close();
    }
}
?>

    
</body>
</html>


<style>

    .divs{
        height:50dvh;
        background-color:lightgray;
    }
    .login-container{
        min-width: 200px;
        width: 500px;
        border:solid lightgray 1px;
        display:block;
        gap:40px;
        margin:0 auto;
        
    }

    .login-container h1{
        font-weight:100;
    }
    .login-container input{
        width: 97%;
        margin-top:25px;
        padding-left:10px;
        height:45px;
        border-radius: 10px;
        border: solid gray 1px;
        font-size: 18px;
        
    }

    .login-container button{
        width: 100%;
        background-color:orange;
        padding:10px;
        font-size:15px;
        border:none;
        color:white;
        
    }

    .login-container form{
        margin-top:50px;
    }

    .login-container p{
        text-align:center;
         margin-top:20px;

    }


    #forgot-pass{
       text-align:rigth;
       
    }

    @media only screen and (max-width: 920px){
        .login-container{
            width: 450px;
        }

    }

    @media only screen and (max-width: 700px){
        .login-container{
            width: 350px;
        }
    }

    @media only screen and (max-width: 450px){
        .login-container{
            width: 280px;
        }

        .divs{
            height: 70dvh;
        }
       
    }

    

</style>