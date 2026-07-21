<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 5</title>
</head>
<body>

<h2>Exercício 5</h2>

<form action="" method="POST">
  <label for="nome">Nome:</label>
  <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>
  <br><br>

  <label for="cidade">Cidade:</label>
  <input type="text" id="cidade" name="cidade" placeholder="Digite sua cidade" required>




  <button type="submit">Enviar</button>
</form>
<br>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']);
    $cidade = htmlspecialchars($_POST['cidade']);

    echo " $nome mora em $cidade ";
}

?>

</body>
</html>
