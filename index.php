<?php
session_start();
$logged = $_SESSION["logged"] ?? false;
if ($logged == false) {
    header("Location: login.php");
    exit;
} else {
    $user = $_SESSION["user"] ?? "";
    $acess_nivel = $_SESSION['acess_nivel'];
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela principal</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
   <h1>Bem vindo <?= $user ?></h1> 
   <a href='logout.php'>Sair</a>
   <?php if ($acess_nivel == "comum") : ?>
        <div>
            <p>Acesso para abertura de chamado</p> 
            <a href='open_task_form.php'>Abrir chamado</a>
            <br>
        </div>
     <?php elseif ($acess_nivel == "admin") : ?>
        <div>
            <p>Acesso para abertura de chamados</p> 
            <a href='open_task_form.php'>Abrir chamado</a>
        </div>
    
        <div>
            <p>Acesso para visualização de chamados abertos</P>
            <a href='task_visualizer.php'>Visualizar</a>
        </div>
    
    <?php endif; ?>


</body>
</html>