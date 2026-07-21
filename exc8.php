<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 8</title>
</head>
<body>

<h2>Exercício 8</h2>

<h2>Insira a largura e altura</h2>

<form action="" method="POST">
  <label for="Largura">Largura:</label>
  <input type="number" id="largura" name="largura" placeholder="Insira o primeiro número" required>
  <br><br>

  <label for="altura">Altura:</label>
  <input type="number" id="altura" name="altura" placeholder="Insira o primeiro número" required>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe os valores digitados
    $largura = ($_POST["largura"]);
    $altura = ($_POST["altura"]);

    // Calcula a área do retângulo 
    $area = $largura * $altura;

    // Mostra o resultado
    echo "<h3>Resultado</h3>";
    echo "A área do retângulo com largura de $largura e altura de $altura é: $area";
}

?>