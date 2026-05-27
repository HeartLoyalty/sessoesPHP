<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Pagina WeB - Sessão de Usuario</title>
</head>
<body>
	
	<?php 
	session_start();
	$_SESSION['name'] = "Administrador";

			//session_unset();

		session_destroy();
	 ?>

	 <h3>Sessão de Usuario</h3>
	 <label>Bem vindo usuario:</label> <?php echo $_SESSION['name']; ?>
	 <br>
	 	 <label> Session ID: </label> <?php echo session_id(); ?>


</body>
</html>