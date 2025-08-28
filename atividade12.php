<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Atividade 12</title>
</head>
<body>
    <div class="container">
        <h1>Atividade 12 - Pirâmide de Palavra</h1>

        <form method="post">
            <label for="palavra">Digite uma palavra:</label>
            <input type="text" name="palavra" id="palavra" required>
            <button type="submit">Imprimir</button>
        </form>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $palavra = strtoupper(trim($_POST["palavra"])); // Deixa em maiúsculas

            echo "<h2>Resultado:</h2>";

            for ($i = 1; $i <= 4; $i++) {
                for ($j = 1; $j <= $i; $j++) {
                    echo $palavra . " ";
                }
                echo "<br>";
            }
        }
        ?>
        <a href="index.php" class="back-button">Voltar para o Início</a>
    </div>
</body>
</html>
