<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Tabuadas de 1 a 10</title>
</head>
<body>

    <h2>Tabuadas de 1 a 10</h2>

    <table>
        <thead>
            <tr>
                <?php
                
                for ($j = 1; $j <= 10; $j++) {
                    echo "<th>Tabuada do $j</th>";
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
            
            for ($i = 1; $i <= 10; $i++) {
                echo "<tr>";
                
                
                for ($j = 1; $j <= 10; $j++) {
                    $resultado = $j * $i;
                    echo "<td>{$j} &times; {$i} = {$resultado}</td>";
                }
                
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>