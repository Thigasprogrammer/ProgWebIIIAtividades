<?php

    $v1 = (float) $_POST['num1'];
    $v2 = (float) $_POST['num2'];
        $operacao = $_POST['operacao'];
        $resultado = "";
    
        if($operacao == "+"){
            $resultado = somar($v1, $v2);
        } else if($operacao == "-"){
            $resultado = subtrair($v1, $v2);
        } else if($operacao == "*"){
            $resultado = multiplicar($v1, $v2);
        } else if($operacao == "/"){
            $resultado = dividir($v1, $v2);
        }

    function somar($v1, $v2){
        return $v1 + $v2;
    }
    function dividir($v1, $v2){
        if($v2 == 0) {
            return "Erro: Divisão por zero";
        }
        return $v1 / $v2;
    }
    function multiplicar($v1, $v2){
        return $v1 * $v2;
    }
    function subtrair($v1, $v2){
        return $v1 - $v2;
    }

    function selecao($operacao, $valor) {
        if ($operacao == $valor) {
            echo "selected";
        }
        echo "";
    }
?>

<script>
    function limparCampos() {
        document.getElementById("num1").value = "";
        document.getElementById("num2").value = "";
        document.getElementById("resultado").value = "";
    }
</script>

<html>
    <body>
        <h3>Calculadora Simples</h3>

        <form action="calc.php" method="post">
            Digite o primeiro número: <br>
            <input type="number" id="num1" name="num1" value="<?php echo $v1; ?>" required><br><br>
            Digite o segundo número: <br>
            <input type="number" id="num2" name="num2" value="<?php echo $v2; ?>" required><br><br>
            Função <br>
            <select name="operacao">
                <option value="+" <?php selecao($operacao, "+"); ?>>Soma</option>
                <option value="-" <?php selecao($operacao, "-"); ?>>Subtração</option>
                <option value="*" <?php selecao($operacao, "*"); ?>>Multiplicação</option>
                <option value="/" <?php selecao($operacao, "/"); ?>>Divisão</option>
            </select><br><br>

            <input type="submit" value="Calcular">
            <input type="button" value="Limpar Campos" onclick="limparCampos()"><br>
            <br>
            Resultado:
            <input type="text" id="resultado" name="resultado" value="<?php echo $resultado; ?>" readonly >
        </form>
    </body>