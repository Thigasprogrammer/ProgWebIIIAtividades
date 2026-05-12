<html>
    <head>
        <meta charset="utf-8">
        <title>Logado </title>
    </head>
    <?php
        session_start();
        if (!isset($_SESSION['logado'])) {
            header("Location: exercicio1a.php");
        } 
    ?>
    <body background="green">
        <center>
            <h1>Estou na página 2</h1>
            <a href="exercicio1a.php">Voltar para a página de login</a>
        </center>
    </body>
</html>