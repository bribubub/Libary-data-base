<html>
	<head>
		<link rel="stylesheet" type="text/css" href="http://fonts.googleapis.com/css?family=Open+Sans:400,300,700">
		<link rel="stylesheet" type="text/css" href="css/header_member_style.css" />
	</head>
	<body>
		<header>
			<div id="cd-logo">
				<a href="../">
					<img src="img/ic_logo2.svg" alt="Logo" width="45" height="45" />
					<p>Library Management System</p>
				</a>
			</div>
			
			<div class="dropdown">
				<button class="dropbtn">
					<p id="librarian-name"><?php echo $_SESSION['username'] ?></p>
				</button>
				<div class="dropdown-content">
					<a>
						<?php
							$query = $con->prepare("SELECT balance FROM member WHERE username = ?;");
							$query->bind_param("s", $_SESSION['username']);
							$query->execute();
							$balance = (int)$query->get_result()->fetch_array()[0];
							echo "Balance: Rs.".$balance;
						?>
					</a>
					<a href="my_books.php">My books</a>
					<a href="../logout.php">Logout</a>
				</div>
			</div>
		</header>
<?php if (basename($_SERVER['SCRIPT_NAME']) !== 'home.php') { ?>
<div style="padding:12px 5%;font-family:'Open Sans',sans-serif;">
    <a href="home.php" style="display:inline-block;padding:8px 18px;background:#343642;color:#fff;text-decoration:none;border-radius:3px;font-size:14px;">&larr; Back</a>
</div>
<?php } ?>

	</body>
</html>