<!DOCTYPE html>
<html lang="en">
<?php

    $nome = $_REQUEST['nome'];
    $idade = $_REQUEST['idade'];

    echo "Os dados informados do cliente <b> $nome </b> foram inseridos com sucesso <br> A idade é $idade";
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu primeiro form</title>
</head>
<body>
    <form method="post" action="cadastro.php">
        nome:<br>
        <input type="text" name="nome"> <br>
        idade: <br>
        <input type="text" name="idade"> <br>
        <br>
        <input type="submit" value="Enviar">

    
    </form>
    
</body>
</html>