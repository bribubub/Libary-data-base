<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "../header.php";
?>

<html>
	<head>
		<title>LMS — Member Registration</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/form_styles.css">
		<link rel="stylesheet" href="css/register_style.css">
	</head>
	<body>
		<form class="cd-form" method="POST" action="#">
			<legend>Create Member Account</legend>
			<p style="margin:-1rem 0 2rem 0; color:#64748b; font-size:1.4rem;">Fill out the form below. New memberships require a minimum deposit of Rs. 500 and librarian approval.</p>
			
				<div class="error-message" id="error-message">
					<p id="error"></p>
				</div>

				<div class="icon">
					<input class="m-name" type="text" name="m_name" placeholder="Full Name" required />
				</div>

				<div class="icon">
					<input class="m-email" type="email" name="m_email" id="m_email" placeholder="Email Address" required />
				</div>
				
				<div class="icon">
					<input class="m-user" type="text" name="m_user" id="m_user" placeholder="Choose a Username" required />
				</div>
				
				<div class="icon">
					<input class="m-pass" type="password" name="m_pass" placeholder="Password" required />
				</div>
			
				<div class="icon">
					<input class="m-balance" type="number" name="m_balance" id="m_balance" min="500" placeholder="Initial Balance (Min. Rs. 500)" required />
				</div>
				
				<input type="submit" name="m_register" value="Submit Registration" style="width:100%;" />

				<div style="text-align:center; margin-top:2rem; padding-top:1.6rem; border-top:1px solid #e2e8f0; font-size:1.4rem;">
					<a href="index.php" style="color:#64748b; font-weight:500;">&larr; Already registered? Sign In</a>
				</div>
		</form>
	</body>
	
	<?php
		if(isset($_POST['m_register']))
		{
			if($_POST['m_balance'] < 500)
				echo error_with_field("Initial balance must be at least 500 in order to create an account", "m_balance");
			else
			{
				$query = $con->prepare("(SELECT username FROM member WHERE username = ?) UNION (SELECT username FROM pending_registrations WHERE username = ?);");
				$query->bind_param("ss", $_POST['m_user'], $_POST['m_user']);
				$query->execute();
				if(mysqli_num_rows($query->get_result()) != 0)
					echo error_with_field("The username you entered is already taken", "m_user");
				else
				{
					$query = $con->prepare("(SELECT email FROM member WHERE email = ?) UNION (SELECT email FROM pending_registrations WHERE email = ?);");
					$query->bind_param("ss", $_POST['m_email'], $_POST['m_email']);
					$query->execute();
					if(mysqli_num_rows($query->get_result()) != 0)
						echo error_with_field("An account is already registered with that email", "m_email");
					else
					{
						$query = $con->prepare("INSERT INTO pending_registrations(username, password, name, email, balance) VALUES(?, ?, ?, ?, ?);");
						$m_pass_hash = sha1($_POST['m_pass']);
						$m_balance = (int)$_POST['m_balance'];
						$query->bind_param("ssssi", $_POST['m_user'], $m_pass_hash, $_POST['m_name'], $_POST['m_email'], $m_balance);
						if($query->execute())
							echo success("Details submitted! You will be notified once a librarian verifies your membership.");
						else
							echo error_without_field("Couldn\'t record details. Please try again later");
					}
				}
			}
		}
	?>
	
</html>
