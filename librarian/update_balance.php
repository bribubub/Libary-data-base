<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "verify_librarian.php";
	require "header_librarian.php";

	$feedback = "";
	if(isset($_POST['m_add']))
	{
		$query = $con->prepare("SELECT username FROM member WHERE username = ?;");
		$query->bind_param("s", $_POST['m_user']);
		$query->execute();
		if(mysqli_num_rows($query->get_result()) != 1)
			$feedback = error_with_field("Invalid username", "m_user");
		else
		{
			$query = $con->prepare("UPDATE member SET balance = balance + ? WHERE username = ?;");
			$balance_to_add = (int)$_POST['m_balance'];
			$query->bind_param("is", $balance_to_add, $_POST['m_user']);
			if(!$query->execute())
				die(error_without_field("ERROR: Couldn\'t add balance"));
			$feedback = success("Balance successfully updated");
		}
	}

	$membersList = mysqli_query($con, "SELECT username, name, balance FROM member ORDER BY username;");
?>

<html>
	<head>
		<title>LMS — Update Member Balance</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css" />
		<link rel="stylesheet" type="text/css" href="../css/form_styles.css" />
		<link rel="stylesheet" href="css/update_balance_style.css">
	</head>
	<body>
		<form class="cd-form" method="POST" action="#">
			<legend>Update Member's Total Balance</legend>
			<p style="margin:-1rem 0 2rem 0; color:#64748b; font-size:1.4rem;">Select a member username to top up their library wallet balance.</p>
			
				<div class="error-message" id="error-message">
					<p id="error"></p>
				</div>
				
				<div class="icon">
					<input class="m-user" type="text" name="m_user" id="m_user" list="member_list" placeholder="Member username (click or type to search)" required />
					<datalist id="member_list">
						<?php
						if ($membersList) {
							while ($m = mysqli_fetch_assoc($membersList)) {
								$mUser = htmlspecialchars($m['username']);
								$mName = htmlspecialchars($m['name']);
								$mBal = (int)$m['balance'];
								echo "<option value='".$mUser."'>".$mName." (Current Balance: Rs. ".$mBal.")</option>";
							}
						}
						?>
					</datalist>
				</div>
				
				<div class="icon">
					<input class="m-balance" type="number" name="m_balance" min="1" placeholder="Balance amount to add (Rs.)" required />
				</div>
				
				<input type="submit" name="m_add" value="Update Balance" style="width:100%;" />
		</form>
		<?php if($feedback) echo $feedback; ?>
	</body>
</html>
