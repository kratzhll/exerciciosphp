<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 13</title>
</head>
<body>

<h2>Exercício 13</h2>

<h2>Informe dois números</h2>

<form action="" method="POST">
  <label for="">Número 1:</label>
  <input type="number" id="numero1" name="numero1" placeholder="Insira o primeiro número" required>
  <br><br>

  <label for="">Número 2:</label>
  <input type="number" id="numero2" name="numero2" placeholder="Insira o segundo número" required>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal (float)
    $numero1 = ($_POST["numero1"]);
    $numero2 = ($_POST["numero2"]);

    // Mostra o resultado formatado em Reais
    echo "<h3>Resultado</h3>";

    if ($numero1 > $numero2) {
        echo "O primeiro número $numero1 é maior que $numero2.";
    } elseif ($numero1 < $numero2) {
        echo "O primeiro número $numero1 é menor que $numero2";

    }
    }
    

?>

</body>
</html>