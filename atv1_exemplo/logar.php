<?php
	$login=$_POST["login"];
	$senha=$_POST["senha"];
	echo "Seu login eh $login e a senha $senha";
	echo "<html>";
	echo "<head>";
	echo "</head>";
	echo "<body>";
	echo "<form id=frm name=frm>";
	echo "Login:<br>";
	echo "<input type=text value=$login>";
	echo "</form>";
	echo "</body>";
	echo "</html>";
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Login</title>
</head>
 
<body>
<form id="frm" name="frm" method="POST" action="resultado.php">
	<strong>Usuário</strong><br>
	Login:<br>
    <input name="login" type="text" value="<?=$login?>" /><br>
	Senha:<br>
    <input name="senha" type="hidden" value="<?=$senha?>" /><br>
	Lembrete:<br>
	<textarea name="msg" cols="20" rows="5" ></textarea><br>
	<input name="memor" type="checkbox" />Memorizar<br>
    <input type="submit" value="Enviar" />
</form>
</body>
</html>