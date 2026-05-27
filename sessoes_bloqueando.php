<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>sessoes bloqueando paginas por sessao</title>
	<?php 
		session_start();
		$_SESSION['nome'] = $_POST['nome'];
		$_SESSION['senha'] = $_POST['senha'];
	 ?>
</head>
<body>
	<b>Funcionario</b><?php echo $_SESSION['nome']; ?>, logado com sucesso.<br>
	<b>Data da Conexão</b><?php date('d/m/Y'); ?><br>
	<b>Hora da Conexão</b><?php date('H/m/s') ?> <br>
	<br>
	<a href="sessoes_verifica_sessao.php">Area de Administrador</a>
</body>
</html>