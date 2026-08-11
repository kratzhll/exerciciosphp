<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <h2>Exercício 3 - Passando o Paramêtro</h2>
    <?php
    function imprimirNumeros($numero) {
    $numeros = [];
    for ($i = 1; $i <= $numero; $i++) {
        $numeros[] = $i;
    }
    echo implode("-", $numeros);
    }
    imprimirNumeros(10);
?>
</body>
</html>
