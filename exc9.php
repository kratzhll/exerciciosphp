<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 9</title>
</head>
<body>

<h2>Exercício 9</h2>

<h2>Informe seu salário</h2>

<form action="" method="POST">
  <label for="">Salário:</label>
  <input type="number" id="salario" name="salario" placeholder="Insira o seu salário" required>
  <br><br>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal (float)
    $salario_atual = ($_POST["salario"]);

    // Calcula 
    $novo_salario = $salario_atual * 1.15;

    // Mostra o resultado formatado em Reais
    echo "<h3>Resultado</h3>";
    echo "O seu salário com 15% de aumento é: R$ " . number_format($novo_salario, 2, ',', '.') ;
}
?>

</body>
</html>