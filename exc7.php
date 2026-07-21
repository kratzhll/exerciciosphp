<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 7</title>
</head>
<body>

<h2>Exercício 7</h2>

<h2>Insira um número</h2>

<form action="" method="POST">
  <label for="numero1">Número 1:</label>
  <input type="number" id="numero1" name="numero1" placeholder="Insira o primeiro número" required>
  <br><br>

  <button type="submit">Enviar</button>
</form>
<br>

<?php

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe os valores digitados
    $numero1 = ($_POST["numero1"]);

    // Calcula cada operação em uma variável separada

    // Mostra o resultado da Soma
    $dobro = $numero1 * 2;
    $triplo = $numero1 * 3;
    $raiz = sqrt($numero1);

    echo "<h3>Resultados</h3>";
    echo "O dobro de $numero1 é: $dobro<br>";
    echo "O triplo de $numero1 é: $triplo<br>";
    echo "A raiz quadrada de $numero1 é: " . number_format($raiz, 2, ',', '.') . "";

}

?>

</body>
</html>