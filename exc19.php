<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 19</title>
</head>
<body>

<h2>Exercício 19</h2>

<h2>Informe o usuário e senha</h2>

<form action="" method="POST">
  <label for="">Usuário:</label>
  <input type="text" id="usuario" name="usuario" placeholder="Insira o usuário" required>
  <br><br>

  <label for="">Senha:</label>
  <input type="number" id="senha" name="senha" placeholder="Insira a senha" required>
  <br><br>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal
    $usuario = ($_POST["usuario"]);
    $senha = ($_POST["senha"]);

    echo "<h3>Resultado:<h3>";

    if ($usuario == "admin" && $senha == "1234") {
        echo "Login realizado com sucesso!";
    }
    else {
        echo "Usuário ou senha incorretos";
    }
}
?>

</body>
</html>