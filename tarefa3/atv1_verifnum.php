<!DOCTYPE html>
<html lang="en">
    <?php
        $num = $_REQUEST['numero'];

        if ($num > 0){
            echo "O numero é <b> positivo </b>";
        }
        else{
            if ($num < 0){
                echo "O numero é <b> negativo </b>";
            }
            else {
                echo "O numero é <b> zero </b>";
            }
        }
    ?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificador de numero positvo/negativo</title>
</head>
<body>
    <form method="post" action="atv1_verifnum.php">
        Digite um numero: <br>
        <input type="number" name="numero"> <br>
        <input type="submit" name="Enviar">

    </form>
    
</body>
</html>