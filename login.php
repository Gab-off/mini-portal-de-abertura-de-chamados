<?php

session_start();

$error = $_SESSION["error"] ?? "";
unset($_SESSION["error"]);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <?php if(!empty($error)): ?>
        <?= $error ?>
        <?php endif ?>
    <form action="login_authenticator.php" method="POST">
        <label for="user">Usuário
            <input type="text" name="user" placeholder="Insira o seu usuário">
        </label>
        <label for="password">Senha
            <input type="password" name="password" placeholder="Insira a sua senha"> 
        </label>
        <button type="submit">Logar</button>
    </form>
</body>
</html>