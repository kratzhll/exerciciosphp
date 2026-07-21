<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 10</title>
</head>
<body>

<h2>Exercício 10</h2>

<h2>Informe seu valor em Celsius</h2>

<form action="" method="POST">
  <label for="">Celsius:</label>
  <input type="number" id="celsius" name="celsius" placeholder="Insira o valor em Celsius" required>
  <br><br>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal (float)
    $celsius = ($_POST["celsius"]);

    // Calcula 
    $fahrenheit = ($celsius * 9 / 5) + 32;

    // Mostra o resultado formatado em Reais
    echo "<h3>Resultado</h3>";
    echo "O valor de Celsius para Fahrenheit é de: " . number_format($fahrenheit, 2, ',', '.') ;
}
?>

</body>
</html>