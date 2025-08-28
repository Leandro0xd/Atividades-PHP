<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Atividade 5</title>
</head>
<body>
    <div class="container">
        <h1>Atividade 5</h1>
        <form action="">
            <label>Classificação de Triângulo: </label>
            <input type="number" name="number1" placeholder="Lado 1", id="number1">
            <input type="number" name="number2" placeholder="Lado 2", id="number2">
            <input type="number" name="number3" placeholder="Lado 3", id="number3">
            <button type="submit" >Enviar</button>
        </form>
        <a href="index.php" class="back-button">Voltar para o Início</a>
    </div>
</body>
</html>

<?php
    if(isset($_GET['number1']) && isset($_GET['number2']) && isset($_GET['number3'])){
        $a = $_GET['number1'];
        $b = $_GET['number2'];
        $c = $_GET['number3'];

        if (($a + $b > $c) && ($a + $c > $b) && ($b + $c > $a)) {
            // Classifica o triângulo
            if ($a == $b && $b == $c) {
                echo "Triângulo Equilátero\n";
            } elseif ($a == $b || $a == $c || $b == $c) {
                echo "Triângulo Isósceles\n";
            } else {
                echo "Triângulo Escaleno\n";
            }
        } else {
            echo "Os lados fornecidos não formam um triângulo.\n";
        }
    }


?>
</body>
</html>