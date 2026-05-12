<?php
	$login=$_POST["login"];
	$senha=$_POST["senha"];
	$msg=$_POST["msg"];
	$memor=$_POST["memor"];
	
?>

<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Resultado</title>
</head> 
<body>
	<textarea name="result" cols="40" rows="10" >
		Login: <?=$login ?>
		Senha: <?=$senha ?>
		Lembrete: <?=$msg ?>
		<?=$memor==true?"Sim":"Nao";?>	
	</textarea><br>
</body>
</html>