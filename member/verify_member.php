<?php
	session_start();
	
	if(empty($_SESSION['type']))
	{
		header("Location: ..");
		exit;
	}
	else if(strcmp($_SESSION['type'], "librarian") == 0)
	{
		header("Location: ../librarian/home.php");
		exit;
	}
?>