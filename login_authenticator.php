<?php

session_start();

$_SESSION["acess_nivel"] = "";
$_SESSION["error"] = "";
$_SESSION["logged"] = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user = htmlspecialchars($_POST['user']) ;
    $user = trim($user) ;
    $password = $_POST['password'];

    if ($user == 'user' && $password == 'user') {
        $_SESSION['user'] = $user;
        $_SESSION["acess_nivel"] = 'comum';
        $_SESSION['logged'] = true;
        header('Location: index.php');
        exit;
    } else if ($user == 'admin'&& $password == 'admin') {
        $_SESSION['user'] = $user;
        $_SESSION["acess_nivel"] = 'admin';
        $_SESSION['logged'] = true;
        header('Location: index.php');
        exit;
} else {
    $_SESSION["error"] = "usuário ou senha incorretos";
    header("Location: login.php");
    exit;
 }
} else {
    header("Location: login.php");
    exit;
}
