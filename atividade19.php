<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="style.css">
    <title>Atividade 19</title>
</head>
<body>
    <div class="container">
        <h1>Atividade 19 - Matriz 5x5 e Diagonal Principal</h1>

        <form method="post">
            <button type="submit" name="gerar">Gerar Matriz</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["gerar"])) {
            // Criar matriz 5x5 com valores aleatórios entre 1 e 100
            $matriz = [];
            for ($i = 0; $i < 5; $i++) {
                for ($j = 0; $j < 5; $j++) {
                    $matriz[$i][$j] = rand(1, 100);
                }
            }

            // Imprimir matriz em tabela
            echo "<h2>Matriz gerada:</h2>";
            echo "<table>";
            for ($i = 0; $i < 5; $i++) {
                echo "<tr>";
                for ($j = 0; $j < 5; $j++) {
                    echo "<td>" . $matriz[$i][$j] . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";

            // Imprimir elementos da diagonal principal
            echo "<h2>Elementos da diagonal principal:</h2>";
            $diagonal = [];
            for ($i = 0; $i < 5; $i++) {
                $diagonal[] = $matriz[$i][$i];
            }

            echo "<p>" . implode(", ", $diagonal) . "</p>";
        }
        ?>
        <a href="index.php" class="back-button">Voltar para o Início</a>
    </div>
</body>
</html>
