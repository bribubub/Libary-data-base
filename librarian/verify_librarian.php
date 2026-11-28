<?php
	session_start();
	
	if(empty($_SESSION['type']))
	{
		header("Location: ..");
		exit;
	}
	else if(strcmp($_SESSION['type'], "member") == 0)
	{
		header("Location: ../member/home.php");
		exit;
	}
?>