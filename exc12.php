<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 12</title>
</head>
<body>

<h2>Exercício 12</h2>

<h2>Informe sua idade</h2>

<form action="" method="POST">
  <label for="">Idade:</label>
  <input type="number" id="idade" name="idade" placeholder="Insira sua idade" required>
  <br><br>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal (float)
    $idade = ($_POST["idade"]);

    // Mostra o resultado formatado em Reais
    echo "<h3>Resultado</h3>";

    if ($idade >= 18) {
        echo "Você tem $idade anos e já é maior de idade.";
    } elseif ($idade < 18) {
        echo "Você tem $idade anos e é menor de idade.";

    }
    }
    

?>

</body>
</html>