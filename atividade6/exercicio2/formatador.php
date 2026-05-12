<html>
    <head>
        <meta charset="UTF-8">
        <title>Formatador Monetário</title>
    </head>

    <?php
        if (isset($_REQUEST["valor"])) {
            $valor = $_REQUEST["valor"];
            $conversao = number_format($valor, 2, ',', '.');
            echo "<p>Valor formatado: R$ $conversao</p>";
        }
    ?>
    <body>
        <h1> Formatador Monetário</h1>
        <form method="post" action="formatador.php">
            Digite um valor: <br>
            <input type="text" name="valor"> <br>
            <input type="submit" value="formatar">
        </form>
    </body>
</html>