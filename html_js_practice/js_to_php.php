<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php

include("pr_header.php");
                                                                                                                    
$users = ['rio', 'winzy', 'jhelyn'];

foreach($users as $user){
    echo $user. "<br>". $user . "<br>";
}

?>
<script>
    var transfer = <?php echo json_encode($users); ?>;
    console.log(transfer);

</script>

