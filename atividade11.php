<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Atividade 11</title>
</head>
<body>
    <div class="container">
        <h1>Atividade 11 - Gerador de Tabuada</h1>

        <form method="post">
            <label for="numero">Digite um número:</label>
            <input type="number" name="numero" id="numero" required>
            <button type="submit">Mostrar Tabuada</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $numero = intval($_POST["numero"]);

            echo "<h2>Tabuada do número $numero</h2>";
            echo "<ul>";

            for ($i = 1; $i <= 10; $i++) {
                $resultado = $numero * $i;
                echo "<li>$numero x $i = $resultado</li>";
            }

            echo "</ul>";
        }
        ?>
        <a href="index.php" class="back-button">Voltar para o Início</a>
    </div>
</body>
</html>
