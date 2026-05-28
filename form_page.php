<?php 

session_start();
if ($_SESSION["logged"] == false) {
    $_SESSION["error"] = "Necessita estar logado para continuar";
    header("Location: login.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abertura de chamado</title>
</head>
<body>
   <form action="" method="POST">
    <h2>Formulário</h2>
   </form> 
</body>
</html>