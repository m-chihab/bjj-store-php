<?php
session_start();
include("connexion.php");

if(isset($_POST['login'])){

$email = $_POST['email'];
$password = $_POST['password'];

$req = $pdo->prepare("SELECT * FROM admin WHERE email=? AND password=?");
$req->execute([$email,$password]);

if($req->rowCount() > 0){

$_SESSION['admin'] = $email;

header("Location: dashboard.php");

}else{
echo "Informations incorrectes";
}

}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body{
    font-family: Arial, sans-serif;
    background:#f4f4f4;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

.login-container{
    background:white;
    width:350px;
    padding:30px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,0.15);
}

.login-container h2{
    text-align:center;
    margin-bottom:25px;
    color:#222;
}

.login-container input{
    width:100%;
    padding:12px;
    margin-bottom:15px;
    border:1px solid #ccc;
    border-radius:5px;
    box-sizing:border-box;
}

.login-container button{
    width:100%;
    padding:12px;
    background:#222;
    color:white;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:16px;
}

.login-container button:hover{
    background:#444;
}
    </style>
</head>
<body>
    <form method="POST">

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<button name="login">Connexion</button>

</form>
</body>
</html>
