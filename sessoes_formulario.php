<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	<?php 
	session_start();

	?>
</head>
<body>
	<b>Funcionario: </b><?php echo $_SESSION['nome']; ?>, logado com sucesso.<br>
	<b>Data da Conexão: </b><?php echo date( "m.d.y"); ?><br>
	<b>Hora da Conexão: </b><?php echo date( 	'd/i/s'); ?> <br>
	<br>
	<a href="sessoes_formulario_valida.php">Area Administrador</a>
</body>
</html>