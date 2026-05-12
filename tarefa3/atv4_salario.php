<!DOCTYPE html>
<html lang="en">
    <?php
        $sal = $_REQUEST['sal'];
        

        if ($sal <= 300){
            $sal = $sal + ($sal * 0.5);
        }
        else{
            $sal = $sal + ($sal * 0.3);
        }
        echo "O salario reajustado é: $sal";
    ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>reajuste de salario</title>
</head>
<body>
    <form method="post" action="atv4_salario.php">
        Digite o salario: <br>
        <input type="number" name="sal"> <br>
        <input type="submit" name="Enviar">

    </form>
    
</body>
</html>