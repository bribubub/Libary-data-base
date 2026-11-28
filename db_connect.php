<?php
	// Database connection (MySQL Server managed with MySQL Workbench).
	// Change the values below, or set the environment variables DB_HOST, DB_PORT,
	// DB_USER, DB_PASS, DB_NAME.
	$db_host = getenv('DB_HOST') ?: 'localhost';
	$db_port = (int)(getenv('DB_PORT') ?: 3306);
	$db_user = getenv('DB_USER') ?: 'root';
	$db_pass = getenv('DB_PASS') ?: 'Kingoflegend234567890';
	$db_name = getenv('DB_NAME') ?: 'librarygh';

	$con = @mysqli_connect($db_host, $db_user, $db_pass, $db_name, $db_port);
	if(!$con)
		die("ERROR: Couldn't connect to database (" . mysqli_connect_error() . ")");

	mysqli_set_charset($con, 'utf8mb4');
?>