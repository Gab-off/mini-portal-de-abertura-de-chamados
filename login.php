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
    <link rel="stylesheet" href="styles.css">
</head>
<body id="body_login">
    <h1 class="head_logo">TOPCOM</h1>
    <div class="login_form_container">
        <form action="login_authenticator.php" method="POST">
            <div class="insert_data_container">
                <div class="insert_data_form">
                    <label for="user">Usuário</label>
                    <input type="text" name="user" placeholder="Insira o seu usuário" required>
                </div>
                <div class="insert_data_form">
                    <label for="password">Senha</label>
                    <input type="password" name="password" placeholder="Insira a sua senha" required> 
                </div>
                <?php if(!empty($error)): ?>
                    <?= "<p class='error_message'>$error</p>" ?>
                    <?php endif ?>
                <input type="submit" value="Logar" class="submit_button">
            </div>
        </form>
    </div>
</body>
</html>