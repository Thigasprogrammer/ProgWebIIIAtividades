<html>
    <?php
    session_start();
    if (isset($_REQUEST["login"])) {
        $_SESSION['logado'] = $_REQUEST["login"];
        echo "Sessão iniciada!";
    }
    ?>

    <head>
        <title>Sessão</title>
        <meta charset="utf-8">
    </head>

    <script>
        function abrirpag(){
            window.location.href = "estudosessao2.php";
        }
    </script>

    <body>
        <form action="estudosessao.php">
            Informe o login: <br>
            <input type="text" name="login">
            <input type="submit" value="Incluir">
            <input type="button" value="Abrir outra página" onclick="abrirpag()"> <br>
        </form>
    </body>

</html>