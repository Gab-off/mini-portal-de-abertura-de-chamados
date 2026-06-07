<?php
session_start();

require_once 'data_form_items.php';

if ($_SESSION["logged"] == false) {
    $_SESSION["error"] = "Necessita estar logado para continuar";
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    var_dump($_POST);
}

/**
 * Variáveis para armazenar os dados de prioridade e tipo de problema
 * @var array $priority - Dados da prioridade do chamado
 * @var array $problem_type - Dados do tipo de problema do chamado
 */
$priority_data = $priority;
$problem_type_data = $problem_type;

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Abertura de chamado</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body class="open-task-form">
    <h2 class="open-task-title">Abertura de formulário</h2>

    <div class="task-form-container">

    <!-- TODO: validar os campos do formulário -->
    <form action="" method="POST">
        <!--TODO: Criar os campos que faltam na abertura de um chamado-->
       <label for="title">Título do chamado</label>
       <input type="text" id="title" name="title">
           
       <label for="description">Descrição do chamado</label>
       <textarea id="description" name="description" rows="5" placeholder="Descreva o problema"></textarea>

       <!--Agrupamento de seleções e grupos de estrutura, tanto para prioridade, quanto para tipo de chamado-->
       <section class="task-selections">
       <label for="priority">Prioridade</label>
        <select id="priority" name="priority">
        <?php foreach ($priority as $value => $label) { ?>
            <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
        <?php } ?>
        </select>

        <label for="type">Tipo de problema</label>
        <select id="type" name="type">
        <?php foreach ($problem_type as $value => $label) { ?>
            <option value="<?php echo $value; ?>"><?php echo $label; ?></option>
        <?php } ?>
        </select>
       </section>

        <input id="open-task" type="submit" value="Abrir chamado">
    </form>
    </div>
</body>
</html>
