<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 21</title>
</head>
<body>

<h2>Exercício 21</h2>

<h2>Informe o dia atual(número)</h2>

<form action="" method="POST">
  <label for="">Dia:</label>
  <input type="text" id="dia" name="dia" placeholder="Insira o dia" required>
  <br><br>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número inteiro
    $dia = intval($_POST["dia"]);

    echo "<h3>Resultado:</h3>";

    // Estrutura de decisão para mostrar o dia da semana correspondente
    switch ($dia) {
        case 1:
            echo "Domingo";
            break;
        case 2:
            echo "Segunda-feira";
            break;
        case 3:
            echo "Terça-feira";
            break;
        case 4:
            echo "Quarta-feira";
            break;
        case 5:
            echo "Quinta-feira";
            break;
        case 6:
            echo "Sexta-feira";
            break;
        case 7:
            echo "Sábado";
            break;
        default:
            echo "Número inválido! Por favor, digite um número de 1 a 7.";
            break;
    }
}
?>

</body>