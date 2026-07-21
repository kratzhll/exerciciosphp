<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 4</title>
</head>
<body>

<h2>Exercício 4</h2>

<form action="" method="POST">
  <label for="nome">Nome:</label>
  <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>

  <button type="submit">Enviar</button>
</form>
<br>

<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']);

    echo "Bem-Vindo $nome ! ";
}

?>

</body>
</html>
