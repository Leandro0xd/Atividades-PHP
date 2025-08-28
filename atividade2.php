<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Atividade 2</title>
</head>
<body>
    <div class="container">
        <h1>Atividade 2</h1>
        <form>
            <label>Teste seu número: </label>
            <input type="number" name="number" placeholder="Número", id="number">
            <button type="submit" >Enviar</button>
        </form>
        <a href="index.php" class="back-button">Voltar para o Início</a>
    </div>
</body>
</html>

<?php
if(isset($_GET['number'])){
    $number = $_GET['number'];

    if($number%10 == 0 && $number%5 == 0 && $number%2 == 0){
        echo "<p>Seu número é divisel por 10, 5 e 2.</p>";
    }elseif($number%10 == 0 && $number%5 == 0 && $number%2 !== 0){
        echo "<p>Seu número é divisivel por 5 e 10.</p>";

    }elseif($number%10 == 0 && $number%5 !== 0 && $number%2 == 0){
        echo "<p>Seu número é divisel por 10 e 2.</p>";

    }elseif($number%10 !== 0 && $number%5 == 0 && $number%2 == 0){
        echo "<p>Seu número é divisel por 5 e 2.</p>";

    }elseif($number%10 == 0 && $number%5 !== 0 && $number%2 !== 0){
        echo "<p>Seu número é divisel por 10</p>";

    }elseif($number%10 !== 0 && $number%5 !== 0 && $number%2 == 0){
        echo "<p>Seu número é divisel por 2</p>";

    }elseif($number%10 !== 0 && $number%5 == 0 && $number%2 !== 0){
        echo "<p>Seu número é divisel por 5</p>";

    }else{
        echo "<p>Seu número não é divisel por 10, 5 e 2.</p>";
    }
}   



?>