<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <link rel="stylesheet" href="dash.css">
</head>
<body>
    <?php

    $uperMaster = "admin@blog.com";
    $uperMaster = "123456";

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($email == $uperMaster && $password == $uperMaster) {
        
    header("Location: index.php");
    }else{

    header("location: login.php?erro=1");
    }
    exit();
    ?>

    <php? if isset($_GET["erro"]): ?>
        <p class="error-alert">Usuário ou senha incorretos!</p>
    <php? endif; ?></php>
</body>
</html>

