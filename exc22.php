<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Exercício 22</title>
</head>
<body>

<h2>Exercício 22</h2>

<h2>Informe o mês(número)</h2>

<form action="" method="POST">
  <label for="">Mês:</label>
  <input type="text" id="mes" name="mes" placeholder="Insira o mês" required>
  <br><br>

  <button type="submit">Enviar</button>
</form>
<br>

<?php
// Verifica se o formulário foi enviado via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Recebe o valor digitado convertendo para número inteiro
    $mes = intval($_POST["mes"]);

    echo "<h3>Resultado:</h3>";

    // Estrutura de decisão para mostrar o mes da semana correspondente
    switch ($mes) {
        case 1:
            echo "Janeiro tem 31 dias";
            break;
        case 2:
            echo "Fevereiro tem 28 dias";
            break;
        case 3:
            echo "Março tem 31 dias";
            break;
        case 4:
            echo "Abril tem 30 dias";
            break;
        case 5:
            echo "Maio tem 31 dias";
            break;
        case 6:
            echo "Junho tem 30 dias";
            break;
        case 7:
            echo "Julho tem 31 dias";
            break;
            case 8:
            echo "Agosto tem 31 dias";
            break;
            case 9:
            echo "Setembro tem 30 dias";
            break;
            case 10:
            echo "Outubro tem 31 dias";
            break;
            case 11:
            echo "Novembro tem tem 30 dias";
            break;
            case 12:
            echo "Dezembro tem 31 dias";
            break;
        default:
            echo "Número inválido! Por favor, digite um número de 1 a 12.";
            break;
    }
}
?>

</body>