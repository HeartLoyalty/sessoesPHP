<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title> Verifica sessao</title>
	<?php 
		session_start();

		if ($_SESSION['nome'] != "master") {
			session_destroy();
			header("location:sessao_bloequeando_paginas.php");
		}
	 ?>
</head>
<body>
	<b>Pagina Autorizada.</b>
</body>
</html>