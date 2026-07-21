<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 16</title>
</head>
<body>

<h2>Exercício 16</h2>

<h2>Informe um número</h2>

<form action="" method="POST">
  <label for="">Número:</label>
  <input type="number" id="numero" name="numero" placeholder="Informe o número" required>
  <br><br>


  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal (float)
    $numero = ($_POST["numero"]);

    // Mostra o resultado formatado em Reais
    echo "<h3>Resultado</h3>";

    // Regra matemática do impar par
    if ($numero % 2 == 0) {
        echo "O numero $numero é par.";
    } else {
        echo "O numero $numero é ímpar.";
    }
}
?>

</body>
</html>