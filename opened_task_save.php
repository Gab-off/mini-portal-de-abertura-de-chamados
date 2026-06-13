<?php
session_start();

date_default_timezone_set("America/Sao_Paulo");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = $_POST["title"];
    $description = $_POST["description"];
    $priority = $_POST["priority"];
    $problem_type = $_POST["type"];

    switch ($priority) {
        case "1":
            $priority = "Urgente";
            break;
        case "2":
            $priority = "Alta";
            break;
        case "3":
            $priority = "Normal";
            break;
        case "4":
            $priority = "Baixa";
            break;
        default:
            $priority = "Normal";
            break;
    }

    $task = [
        "title" => $title,
        "description" => $description,
        "priority" => $priority,
        "problem_type" => $problem_type,
        "status" => "Aberta",
        "data" => date("Y-m-d H:i:s"),
    ];
    $_SESSION["tasks"][] = $task;
    header("Location: task_visualizer.php");
    exit();
} else {
    header("Location: index.php");
    exit();
}
