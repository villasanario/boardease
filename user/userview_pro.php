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
    <div class="pro-con">
        <div class="pro-1">
            <img src="image.png" alt="">
            <div class="details">
                <h1><i class="ri-user-fill"></i>Rio Cagape Villasana</h1>
                <h2><i class="ri-hashtag"></i>User no. 973948267</h2>
                <h3><i class="ri-phone-fill"></i>Contact no. 098773948267</h3>
                <h3><i class="ri-mail-fill"></i>Email. riovillasana01@gmail.com</h3>

            </div>
        </div>
        <style>
            .details i{
                margin-right: 10px;
            }
        </style>
        <div class="pro-2">
            <div class="user-address">
                <h2><i class="ri-map-pin-fill"></i>User Address</h2>
                <div class="user-add-details">
                <div class="prt1">
                    <h3>City / Municipality : Himamaylan City</h3>
                <h3>Street : Menez Street</h3>
                </div>
                <div class="prt2">
                    <h3>Barangay: baranggay 4</h3>
                <h3>Purok : Purok 7</h3>
                </div>
                <h3>Zip code: 6108</h3>
                
                </div>
            </div>
            <div class="user-address">
                <h2><i class="ri-map-pin-fill"></i>User Address</h2>
                <div class="user-add-details">
                <div class="prt1">
                    <h3>Name: Rio Cagape Villasana</h3>
                <h3>Name: Rio Cagape Villasana</h3>
                </div>
                <div class="prt2">
                    <h3>Name: Rio Cagape Villasana</h3>
                <h3>Name: Rio Cagape Villasana</h3>
                </div>
                
                </div>
            </div>
            <div class="user-address">
                <h2><i class="ri-map-pin-fill"></i>User Address</h2>
                <div class="user-add-details">
                <div class="prt1">
                    <h3>Name: Rio Cagape Villasana</h3>
                <h3>Name: Rio Cagape Villasana</h3>
                </div>
                <div class="prt2">
                    <h3>Name: Rio Cagape Villasana</h3>
                <h3>Name: Rio Cagape Villasana</h3>
                </div>
                
                </div>
            </div>
                
        </div>
    </div>
</body>
</html>

<style>
    .pro-con{
        display: flex;
        flex-direction: column;
        max-width: 900px;
       
        justify-content: center;
        margin: auto;
       
    }

    .pro-1{
        margin-top: 50px;
        display: flex;
        align-items: center;
        line-height: 50px;
        padding: 40px;
    }

    .pro-1 img{
        height: 200px;
        border: solid black 9px;
        margin-right: 40px;
    }

    .pro-2{
        
        padding: 40px;
    }

    .pro-2 h2{
        background-color: lightgray;
        padding: 10px;
        margin-bottom: 20px;
    }

    .pro-2 i{
        margin-right: 10px;
    }
    .pro-2 .user-add-details{
        line-height: 40px;
        display: flex;
        gap: 70px;
    }
    .user-address{
        margin-bottom: 40px;
    }

    
</style>