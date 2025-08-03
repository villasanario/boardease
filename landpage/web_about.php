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
    <div class="about-con">
        <div class="con-1">
            <h1>About Carlos Hilado Memorial State University</h1>
            <p>Carlos Hilado Memorial State University (CHMSU) is a premier state university in the Philippines dedicated to providing affordable, high-quality education that prepares students to become globally competitive and socially responsible individuals.</p>
        </div>
        <img src="../assets/images/chmsubg2.JPG" alt="">
    <div class="con-2">
            <p>With its commitment to academic excellence and community development, CHMSU continues to nurture students not just intellectually, but also morally and socially.
<br> <br>
Located across multiple campuses in Negros Occidental, CHMSU offers a wide range of undergraduate and graduate programs in science, technology, education, business, and the arts. The university also supports innovation and research efforts aimed at addressing real-world challenges, especially within local communities.</p>
        </div>
    </div>
    
</body>
</html>

<style>

    .con-2{
        margin-top: 20px;
    }
    .con-1 h1, p{
        margin-bottom: 20px;
    }

    .con-1 h1{
        font-size: 40px;
    }

    
    .about-con{
        width: 900px;
        margin: auto;
        margin-top: 50px;
        
        
    }

    .about-con p{
        font-size: 20px;
    }

    .about-con img{
        filter:brightness(70%);
        height: 500px;
        width: 100%;
    }

    .con-1{
        
    }



    

    @media only screen and (max-width: 920px){
        .about-con{
            padding: 10px;
            width: 550px;
        }

        .about-con img{
            height: 300px;
            
        }

    }

    @media only screen and (max-width: 700px){
        .about-con{
            padding: 10px;
            width: 450px;
        }

    }

    @media only screen and (max-width: 450px){

        .about-con img{
            height: 200px;
            
        }

        .about-con{
            padding: 10px;
            width: 350px;
        }
    }
</style>