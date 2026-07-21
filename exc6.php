<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 6</title>
</head>
<body>

<h2>Exercício 6</h2>

<h2>Insira dois números</h2>

<form action="" method="POST">
  <label for="numero1">Número 1:</label>
  <input type="number" id="numero1" name="numero1" placeholder="Insira o primeiro número" required>
  <br><br>

  <label for="numero2">Número 2:</label>
  <input type="number" id="numero2" name="numero2" placeholder="Insira o segundo número" required>

  <button type="submit">Enviar</button>
</form>
<br>

<?php

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe os valores digitados
    $numero1 = ($_POST["numero1"]);
    $numero2 = ($_POST["numero2"]);

    // Calcula cada operação em uma variável separada
    $soma = $numero1 + $numero2;
    $subtracao = $numero1 - $numero2;
    $multiplicacao = $numero1 * $numero2;
    $divisao = $numero1 / $numero2;

    // Mostra o resultado da Soma
    echo "<h3>Resultado da Soma</h3>";
    echo "$numero1 + $numero2 = $soma";

    // Mostra o resultado da Subtração
    echo "<h3>Resultado da Subtração</h3>";
    echo "$numero1 - $numero2 = $subtracao";

    // Mostra o resultado da Multiplicação
    echo "<h3>Resultado da Multiplicação</h3>";
    echo "$numero1 * $numero2 = $multiplicacao";

    // Mostra o resultado da Divisão
    echo "<h3>Resultado da Divisão</h3>";
    echo "$numero1 / $numero2 = $divisao";
}

?>

</body>
</html>