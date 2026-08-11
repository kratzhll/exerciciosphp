<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 2</title>
</head>
<body>

<h2>Exercício 2 - Formulários com GET e POST</h2>

<form action="" method="GET">
  <label for="nome">Nome(GET):</label><br>
  <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>

  <button type="submit">Enviar</button><br>
</form>
<form action="" method="POST">
  <label for="nome">Nome(POST):</label><br>
  <input type="text" id="nome" name="nome" placeholder="Digite seu nome" required>

  <button type="submit">Enviar</button>
</form>
<br>

<?php

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $nome = htmlspecialchars($_GET['nome']);

    echo "Boa noite no GET, $nome ! ";
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']);

    echo "Boa noite no POST, $nome ! ";
}

?>

</body>
</html>