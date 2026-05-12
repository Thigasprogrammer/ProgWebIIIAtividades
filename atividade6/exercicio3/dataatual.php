<html>
    <head>
        <meta charset="UTF-8">
        <title>Data Atual</title>
    </head>
    <body>

        <h1>Data e Hora atual, de amanhã e daqui a 7 dias</h1>

        <?php
        echo "Agora: " . date("d/m/Y H:i:s");
        ?>
        <br>
        <br>
        <?php
        $amanha = strtotime("+1 day");
        echo "Amanhã: " . date("d/m/Y H:i:s", $amanha);
        ?>
        <br>
        <br>
        <?php
        $setedias = strtotime("+7 days");
        echo "Daqui a 7 dias: " . date("d/m/Y H:i:s", $setedias);
        ?>
    </body>
</html>