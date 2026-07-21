<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exemplo de Soma</title>
</head>
<body>

<h2>Somar dois números</h2>

<form method="post">

    Número 1:
    <input type="number" name="numero1">

    <br><br>

    Número 2:
    <input type="number" name="numero2">

    <br><br>

    <input type="submit" value="Somar">

</form>

<?php

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe os valores digitados
    $numero1 = $_POST["numero1"];
    $numero2 = $_POST["numero2"];

    // Faz a soma
    $resultado = $numero1 + $numero2;

    // Mostra o resultado
    echo "<h3>Resultado da Soma</h3>";
    echo "$numero1 + $numero2 = $resultado";

}

?>

</body>
</html>