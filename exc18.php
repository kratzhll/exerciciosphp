<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 18</title>
</head>
<body>

<h2>Exercício 18</h2>

<h2>Informe o valor de compra</h2>

<form action="" method="POST">
  <label for="">Valor de compra:</label>
  <input type="number" id="valor" name="valor" placeholder="Informe o valor" required>
  <br><br>


  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número decimal (float)
    $valor = floatval($_POST["valor"]);

    // Mostra o resultado formatado em Reais
    echo "<h3>Resultado</h3>";

    // Regra matemática do desconto
    if ($valor > 200) {
        $valor_com_desconto = $valor - ($valor * 0.10);
        echo "O valor com 10% de desconto é: R$ " . number_format($valor_com_desconto, 2, ',', '.');
    } else {
        echo "O valor sem desconto é: R$ " . number_format($valor, 2, ',', '.');
    }
}
?>

</body>
</html>