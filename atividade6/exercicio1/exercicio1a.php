<html>
    <head>
        <meta charset="utf-8">
        <title>Logado </title>
    </head>
    <?php
        session_start();
        if (isset($_REQUEST["login"]) && isset($_REQUEST["senha"])) {
            $login = $_REQUEST["login"];
            $senha = $_REQUEST["senha"];
            if ($login == "admin" && $senha == "1234") {
                $_SESSION['logado'] = true;
                echo "<p>Bem-vindo, $login!</p>";
            } else {
                echo "<p>Login ou senha incorretos.</p>";
                if (isset($_SESSION['logado'])) {
                    unset($_SESSION['logado']);
                }
            }
        }       
    ?>
    <body>
        <form action="exercicio1a.php" method="post">
            login: <br>
            <input type="text" name="login"> <br>
            senha: <br>
            <input type="password" name="senha"> <br>
            <input type="submit" value="Enviar">
        </form>
    </body>
</html>