<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "../verify_logged_out.php";

	$login_error = "";
	if(isset($_POST['l_login']))
	{
		$query = $con->prepare("SELECT id FROM librarian WHERE username = ? AND password = ?;");
		$l_user = $_POST['l_user'];
		$l_pass = sha1($_POST['l_pass']);
		$query->bind_param("ss", $l_user, $l_pass);
		$query->execute();
		$result = $query->get_result();
		if(mysqli_num_rows($result) != 1)
			$login_error = error_without_field("Invalid username/password combination");
		else
		{
			$_SESSION['type'] = "librarian";
			$_SESSION['id'] = mysqli_fetch_array($result)[0];
			$_SESSION['username'] = $_POST['l_user'];
			header('Location: ' . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/home.php');
			exit;
		}
	}

	require "../header.php";
?>

<html>
	<head>
		<title>LMS — Librarian Login</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/form_styles.css">
		<link rel="stylesheet" type="text/css" href="css/index_style.css">
	</head>
	<body>
		<form class="cd-form" method="POST" action="#">
			<legend>Librarian Sign In</legend>
			<p style="margin:-1rem 0 2rem 0; color:#64748b; font-size:1.4rem;">Enter your staff credentials to access the management dashboard.</p>

			<div class="error-message" id="error-message">
				<p id="error"></p>
			</div>
			
			<div class="icon">
				<input class="l-user" type="text" name="l_user" placeholder="Librarian Username" required />
			</div>
			
			<div class="icon">
				<input class="l-pass" type="password" name="l_pass" placeholder="Password" required />
			</div>
			
			<input type="submit" value="Sign In to Dashboard" name="l_login" style="width:100%;" />

			<div style="text-align:center; margin-top:2rem; padding-top:1.6rem; border-top:1px solid #e2e8f0;">
				<a href="../index.php" style="color:#64748b; font-weight:500; font-size:1.4rem;">&larr; Back to Portal Selection</a>
			</div>
		</form>
		<?php if($login_error) echo $login_error; ?>
	</body>
</html>
