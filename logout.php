<?php

session_start();
unset($_SESSION["user"]);
unset($_SESSION["password"]);
$_SESSION["logged"] = false;
header("Location: login.php");
exit();