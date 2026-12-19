<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "../verify_logged_out.php";

	$login_error = "";
	if(isset($_POST['m_login']))
	{
		$query = $con->prepare("SELECT id, balance FROM member WHERE username = ? AND password = ?;");
		$m_user = $_POST['m_user'];
		$m_pass = sha1($_POST['m_pass']);
		$query->bind_param("ss", $m_user, $m_pass);
		$query->execute();
		$result = $query->get_result();
		
		if(mysqli_num_rows($result) != 1)
			$login_error = error_without_field("Invalid details or Account has not been activated yet!");
		else 
		{
			$resultRow = mysqli_fetch_array($result);
			$balance = $resultRow[1];
			if($balance < 0){
				$login_error = error_without_field("Your account has been suspended. Please contact librarian for further information!");
			} else {
				$_SESSION['type'] = "member";
				$_SESSION['id'] = $resultRow[0];
				$_SESSION['username'] = $_POST['m_user'];
				header('Location: ' . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/home.php');
				exit;
			}
		}
	}

	require "../header.php";
?>

<html>
	<head>
		<title>LMS — Member Login</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/form_styles.css">
		<link rel="stylesheet" type="text/css" href="css/index_style.css">
	</head>
	<body>
		<form class="cd-form" method="POST" action="#">
			<legend>Member Sign In</legend>
			<p style="margin:-1rem 0 2rem 0; color:#64748b; font-size:1.4rem;">Sign in to browse the catalog and manage your borrowed books.</p>
			
			<div class="error-message" id="error-message">
				<p id="error"></p>
			</div>
			
			<div class="icon">
				<input class="m-user" type="text" name="m_user" placeholder="Username" required />
			</div>
			
			<div class="icon">
				<input class="m-pass" type="password" name="m_pass" placeholder="Password" required />
			</div>
			
			<input type="submit" value="Sign In" name="m_login" style="width:100%;" />
			
			<div style="text-align:center; margin-top:2.2rem; padding-top:1.6rem; border-top:1px solid #e2e8f0; font-size:1.4rem;">
				<p style="margin:0 0 1rem 0; color:#475569;">Don't have an account? <a href="register.php" style="font-weight:600; color:#2563eb;">Register Now</a></p>
				<a href="../index.php" style="color:#64748b; font-weight:500;">&larr; Back to Portal Selection</a>
			</div>
		</form>
		<?php if($login_error) echo $login_error; ?>
	</body>
</html>
