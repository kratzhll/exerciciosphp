<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 15</title>
</head>
<body>

<h2>Exercício 15</h2>

<h2>Informe suas notas</h2>

<form action="" method="POST">
  <label for="">Nota 1:</label>
  <input type="number" id="nota1" name="nota1" placeholder="Insira o primeiro número" required>
  <br><br>

  <label for="">Nota 2:</label>
  <input type="number" id="nota2" name="nota2" placeholder="Insira o segundo número" required>
  <br><br>

  <label for="">Nota 3:</label>
  <input type="number" id="nota3" name="nota3" placeholder="Insira o segundo número" required>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal
    $nota1 = ($_POST["nota1"]);
    $nota2 = ($_POST["nota2"]);
    $nota3 = ($_POST["nota3"]);

    $media = ($nota1 + $nota2 + $nota3) / 3;
    echo "<h3>Resultado:<h3>";
    echo "A média das notas é: " . number_format($media, 2, ',', '.');
}
?>

</body>
</html>