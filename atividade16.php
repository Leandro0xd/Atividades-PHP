<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="style.css">
    <title>Atividade 16</title>
</head>
<body>
    <div class="container">
        <h1>Atividade 16 - Números Par ou Ímpar</h1>

        <?php
        if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["numeros"])) {
            $numeros = $_POST["numeros"];
            echo "<h2>Resultado:</h2>";
            echo "<ul>";
            foreach ($numeros as $num) {
                $numInt = intval($num);
                $parImpar = ($numInt % 2 == 0) ? "par" : "ímpar";
                echo "<li>Número $numInt é <strong>$parImpar</strong></li>";
            }
            echo "</ul>";
        } else {
        ?>

        <form method="post">
            <?php
            // Gera 15 campos para entrada de números
            for ($i = 1; $i <= 15; $i++) {
                echo "<label for='num$i'>Número $i:</label> ";
                echo "<input type='number' name='numeros[]' id='num$i' required><br><br>";
            }
            ?>
            <button type="submit">Enviar</button>
        </form>

        <?php } ?>
        <a href="index.php" class="back-button">Voltar para o Início</a>
    </div>
</body>
</html>
