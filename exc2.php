<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício N2</title>
</head>
<body>

<h2>Exercício N2</h2>

<form method="post">

    Idade
    <input type="number" name="idade">

    <br><br>

    Nome
    <input type="text" name="nome">

    <br><br>

    <input type="submit" value="Enviar">

</form>

<?php

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe os valores digitados
    $idade = $_POST["idade"];
    $nome = $_POST["nome"];


    // Mostra o resultado
    echo "<h3>Meu nome é $nome e tenho $idade anos.</h3>";


}

?>

</body>
</html>