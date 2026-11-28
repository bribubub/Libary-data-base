<?php
	require "../db_connect.php";
	require "verify_librarian.php";

	if(isset($_GET['id']))
	{
		$id = $_GET['id'];
		$query = $con->prepare("DELETE FROM book WHERE isbn = ?;");
		$query->bind_param("s", $id);

		if($query->execute())
		{
			header("Location: delete_book.php");
			exit;
		}
		else
		{
			echo "ERROR!!";
		}
	}
	else
	{
		header("Location: delete_book.php");
		exit;
	}
?>