<!DOCTYPE html>
<html lang="en">
    <?php
        $num1 = $_REQUEST['num1'];
        $num2 = $_REQUEST['num2'];

        if ($num1 <= $num2){
            echo "$num1 $num2";
        }
        else{
            echo "$num2 $num1";
        }
    ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificador de numero positvo/negativo</title>
</head>
<body>
    <form method="post" action="atv3_ordencresc.php">
        Digite um primeiro numero: <br>
        <input type="number" name="num1"> <br>
        Digite um segundo numero: <br>
        <input type="number" name="num2"> <br>
        <input type="submit" name="Enviar">

    </form>
    
</body>
</html>