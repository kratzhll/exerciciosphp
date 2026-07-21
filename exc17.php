<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 17</title>
</head>
<body>

<h2>Exercício 17</h2>

<h2>Informe um ano</h2>

<form action="" method="POST">
  <label for="">Ano:</label>
  <input type="number" id="ano" name="ano" placeholder="Informe o ano" required>
  <br><br>


  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal (float)
    $ano = ($_POST["ano"]);

    // Mostra o resultado formatado em Reais
    echo "<h3>Resultado</h3>";

    // Regra matemática do ano bissexto
    if (($ano % 4 == 0 & $ano % 100 != 0) || ($ano % 400 == 0)) {
        echo "O ano $ano é bissexto.";
    } else {
        echo "O ano $ano não é bissexto.";
    }
}
?>

</body>
</html>