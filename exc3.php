<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 3</title>
</head>
<body>

<h2>Exercício 3</h2>

<form method="post">

    Produto:
    <input type="text" name="produto">

    <br><br>

    Quantidade:
    <input type="number" name="quantidade">

    <br><br>

    Valor Unitario:
    <input type="number" step="0.01" name="valor">

    <br><br>

    <input type="submit" value="Calcular">

</form>

<?php

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe os valores digitados
    $produto = $_POST["produto"];
    $quantidade = $_POST["quantidade"];
    $valor = $_POST["valor"];

    // Faz o cálculo do total
    $total = $quantidade * $valor;

    // Mostra o resultado formatado
    echo "<h3>Resultado:</h3>";
    echo "Produto: $produto<br>";
    echo "Quantidade: $quantidade<br>";
    echo "Valor Unitário: R$ " . number_format($valor, 2, ',', '.') . "<br>";
    echo "Total: R$ " . number_format($total, 2, ',', '.') . "";

}

?>

</body>
</html>