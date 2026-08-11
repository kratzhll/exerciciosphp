<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Formulário com PHP</title>
</head>
<body>

    <h2>Digite um número</h2>
    
    <form method="POST" action="">
        <label for="numero">Número:</label>
        <input type="number" name="numero" id="numero" required>
        <button type="submit">Enviar</button>
    </form>

    <?php
  
    function processarNumero($num) {
    
        if ($num % 2 == 0) {
            return "O número $num é **par**.";
        } else {
            return "O número $num é **ímpar**.";
        }
    }

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $numeroDigitado = $_POST['numero'];


        $resultado = processarNumero($numeroDigitado);

        echo "<h3>Resultado:</h3>";
        echo "<p>$resultado</p>";
    }
    ?>

</body>
</html>