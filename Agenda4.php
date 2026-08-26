<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">

    <title>Lista de Tarefas</title>
</head>

<body>

<div class="w3-container w3-teal">
    <h2>Minha Lista de Tarefas</h2>
</div>

<div class="w3-container">

<?php

$tarefas = [
    "Estudar PHP",
    "Fazer atividade da ETEC",
    "Praticar programação",
    "Organizar os arquivos",
    "Enviar atividade"
];

function mostrarTarefa($numero, $tarefa)
{
    echo '<div class="w3-panel w3-light-grey">';
    echo '<p><b>' . $numero . '.</b> ' . $tarefa . '</p>';
    echo '</div>';
}

echo '<h3>Tarefas</h3>';

$numero = 1;

foreach ($tarefas as $tarefa)
{
    mostrarTarefa($numero, $tarefa);
    $numero++;
}

?>

</div>

</body>

</html>