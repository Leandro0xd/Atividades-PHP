<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Atividade 1</title>
</head>
<body>
    <div class="container">
        <h1>Atividade 1</h1>
        <form>
    <label> Numero 1: </label> 
    <input type="number" name="number1" id="number1" placeholder="Escolha um número" />
    
 

    <label> Numero 2: </label>
    <input type="number" name="number2" id="number2" placeholder="Escolha um número" />
    <button type="submit">Enviar</button> 

    </form>
        <a href="index.php" class="back-button">Voltar para o Início</a>
    </div>
</body>
</html>


<?php 
 if(isset($_GET['number1']) && isset($_GET['number2'])){
    $num1 = $_GET['number1'];
    $num2 = $_GET['number2'];
    $sum = $num1 + $num2;

    if($sum > 20) {
        echo "Resultado: " . $sum += 8;
    } else {
        echo "Resultado: " . $sum -= 5;
    }
}


?>