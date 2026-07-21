<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 14</title>
</head>
<body>

<h2>Exercício 14</h2>

<h2>Informe uma nota</h2>

<form action="" method="POST">
  <label for="">Nota:</label>
  <input type="number" id="nota" name="nota" placeholder="Informe sua nota" required>
  <br><br>


  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal (float)
    $nota = ($_POST["nota"]);

    // Mostra o resultado formatado em Reais
    echo "<h3>Resultado</h3>";

    if ($nota >= 7) {
        echo "Sua nota $nota é maior que a média, você passou!";
    } elseif ($nota < 7) {
        echo "Sua nota $nota é menor que a média, você reprovou.";

    }
    }
    

?>

</body>
</html>