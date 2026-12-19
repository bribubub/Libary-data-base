<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$current_script = basename($_SERVER['SCRIPT_NAME']);
$query = $con->prepare("SELECT balance FROM member WHERE username = ?;");
$query->bind_param("s", $_SESSION['username']);
$query->execute();
$balRow = $query->get_result()->fetch_array();
$balance = $balRow ? (int)$balRow[0] : 0;
?>
<html>
	<head>
		<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
		<link rel="stylesheet" type="text/css" href="css/header_member_style.css" />
	</head>
	<body>
		<header>
			<div id="cd-logo">
				<a href="home.php">
					<img src="img/ic_logo2.svg" alt="Logo" width="40" height="40" />
					<p>Library Management System</p>
				</a>
			</div>
			
			<div class="header-right">
				<a href="home.php" class="nav-link-pill <?php echo $current_script === 'home.php' ? 'active' : ''; ?>">Browse Catalog</a>
				<a href="my_books.php" class="nav-link-pill <?php echo $current_script === 'my_books.php' ? 'active' : ''; ?>">My Books</a>
				<span class="balance-pill">Balance: Rs. <?php echo number_format($balance); ?></span>
				<div class="dropdown">
					<button class="dropbtn">
						<p id="librarian-name"><?php echo htmlspecialchars($_SESSION['username']); ?></p>
					</button>
					<div class="dropdown-content">
						<a>Balance: Rs. <?php echo number_format($balance); ?></a>
						<a href="home.php">Browse Catalog</a>
						<a href="my_books.php">My Books</a>
						<a href="../logout.php">Logout</a>
					</div>
				</div>
			</div>
		</header>
<?php if ($current_script !== 'home.php') { ?>
<div class="subnav-bar">
    <a href="home.php" class="btn-back">&larr; Back to Catalog</a>
</div>
<?php } ?>

	</body>
</html>
