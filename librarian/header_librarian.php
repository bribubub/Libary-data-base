<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<html>
<head>
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
    <link rel="stylesheet" type="text/css" href="css/header_librarian_style.css" />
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
        <span class="role-pill">Librarian Portal</span>
        <div class="dropdown">
            <button class="dropbtn">
                <p id="librarian-name"><?php echo htmlspecialchars(isset($_SESSION['username']) ? $_SESSION['username'] : 'harry'); ?></p>
            </button>
            <div class="dropdown-content">
                <a href="home.php">Dashboard</a>
                <a href="display_books.php">Book Catalog</a>
                <a href="../logout.php">Logout</a>
            </div>
        </div>
    </div>
</header>
<?php if (basename($_SERVER['SCRIPT_NAME']) !== 'home.php') { ?>
<div class="subnav-bar">
    <a href="home.php" class="btn-back">&larr; Back to Dashboard</a>
</div>
<?php } ?>

</body>
</html>
