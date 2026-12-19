<?php
	require "db_connect.php";
	session_start();
	
	if(empty($_SESSION['type']));
	else if(strcmp($_SESSION['type'], "librarian") == 0)
	{
		header("Location: librarian/home.php");
		exit;
	}
	else if(strcmp($_SESSION['type'], "member") == 0)
	{
		header("Location: member/home.php");
		exit;
	}

	require "header.php";
?>

<html>
	<head>
		<title>LMS — Select Portal</title>
		<link rel="stylesheet" type="text/css" href="css/global_styles.css" />
		<link rel="stylesheet" type="text/css" href="css/index_style.css" />
	</head>
	<body>
		<div class="portal-wrapper">
			<div class="portal-hero">
				<h1>Welcome to the Library Portal</h1>
				<p>Choose your role below to sign in, browse the collection, or manage library operations.</p>
			</div>

			<div id="allTheThings">
				<a class="portal-card" href="member/">
					<div class="portal-card-icon">
						<img src="img/ic_membership.svg" alt="Member Login" />
					</div>
					<h2>Member Portal</h2>
					<p>Search available books, submit borrow requests, check your account balance, and manage returns.</p>
					<span class="portal-cta">Member Sign In &rarr;</span>
				</a>

				<a class="portal-card" id="librarian-link" href="librarian/">
					<div class="portal-card-icon">
						<img src="img/ic_librarian2.svg" alt="Librarian Login" />
					</div>
					<h2>Librarian Portal</h2>
					<p>Manage book inventory, approve pending book requests and member signups, and send due reminders.</p>
					<span class="portal-cta">Librarian Sign In &rarr;</span>
				</a>
			</div>
		</div>
	</body>
</html>
