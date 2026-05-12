<!DOCTYPE html>
<html lang="en">
    <?php
        $num1 = $_REQUEST['num1'];
        $num2 = $_REQUEST['num2'];
        $num3 = $_REQUEST['num3'];
        $num4 = $_REQUEST['num4'];

        $soma = $num1 + $num2;
        $mult = $num3 * $num4;

        if ($soma > $mult){
            echo "$num1 + $num2 é <b> maior </b> que $num3 * $num4";
        }
        else{
            if ($soma < $mult){
                echo "$num1 + $num2 é <b> menor </b> que $num3 * $num4";
            }
            else {
                echo "$num1 + $num2 é <b> igual </b> à $num3 * $num4";
            }
        }
    ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificador de numero positvo/negativo</title>
</head>
<body>
    <form method="post" action="atv2_somasemult.php">
        Digite um primeiro numero: <br>
        <input type="number" name="num1"> <br>
        Digite um segundo numero: <br>
        <input type="number" name="num2"> <br>
        Digite um terceiro numero: <br>
        <input type="number" name="num3"> <br>
        Digite um quarto numero: <br>
        <input type="number" name="num4"> <br>
        <input type="submit" name="Enviar">

    </form>
    
</body>
</html>