<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "verify_librarian.php";
	require "header_librarian.php";
?>

<html>
	<head>
		<title>LMS</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/custom_checkbox_style.css">
		<link rel="stylesheet" type="text/css" href="css/pending_registrations_style.css">
	</head>
	<body>
		<?php
			$header = 'From: <noreply@libraryms.com>' . "\r\n";
			$feedback = "";

			if(isset($_POST['l_confirm']))
			{
				$members = 0;
				foreach($_POST as $key => $val)
				{
					if(strpos($key, 'cb_') === 0)
					{
						$username = $val;
						$query = $con->prepare("SELECT * FROM pending_registrations WHERE username = ?;");
						$query->bind_param("s", $username);
						$query->execute();
						$row = mysqli_fetch_array($query->get_result());
						if(!$row) continue;
						
						$query = $con->prepare("INSERT INTO member(username, password, name, email, balance) VALUES(?, ?, ?, ?, ?);");
						$balance = (int)$row[4];
						$query->bind_param("ssssi", $username, $row[1], $row[2], $row[3], $balance);
						if(!$query->execute())
							die(error_without_field("ERROR: Couldn\'t insert values"));
						$members++;
						
						$to = $row[3];
						$subject = "Library membership has been accepted";
						$message = "Your membership has been accepted by the library. You can now issue books using your account.";
						@mail($to, $subject, $message, $header);
					}
				}
				if($members > 0)
					$feedback = success("Successfully added ".$members." members");
				else
					$feedback = error_without_field("No registration selected");
			}
			
			if(isset($_POST['l_delete']))
			{
				$requests = 0;
				foreach($_POST as $key => $val)
				{
					if(strpos($key, 'cb_') === 0)
					{
						$username = $val;
						$query = $con->prepare("SELECT email FROM pending_registrations WHERE username = ?;");
						$query->bind_param("s", $username);
						$query->execute();
						$row = mysqli_fetch_array($query->get_result());
						if(!$row) continue;
						$email = $row[0];
						
						$query = $con->prepare("DELETE FROM pending_registrations WHERE username = ?;");
						$query->bind_param("s", $username);
						if(!$query->execute())
							die(error_without_field("ERROR: Couldn\'t delete values"));
						$requests++;
						
						$to = $email;
						$subject = "Library membership rejected";
						$message = "Your membership has been rejected by the library. Please contact a librarian for further information.";
						@mail($to, $subject, $message, $header);
					}
				}
				if($requests > 0)
					$feedback = success("Successfully Deleted ".$requests." requests");
				else
					$feedback = error_without_field("No registration selected");
			}

			$query = $con->prepare("SELECT username, name, email, balance FROM pending_registrations");
			$query->execute();
			$result = $query->get_result();
			$rows = mysqli_num_rows($result);
			if($rows == 0)
			{
				echo "<div class='cd-form'><div class='error-message' id='error-message'><p id='error'></p></div></div>";
				echo "<h2 align='center'>None at the moment!</h2>";
			}
			else
			{
				echo "<form class='cd-form' method='POST' action='#'>";
				echo "<center><legend>Pending Membership Registration</legend></center>";
				echo "<div class='error-message' id='error-message'>
						<p id='error'></p>
					</div>";
				echo "<table width='100%' cellpadding=10 cellspacing=10>
						<tr>
							<th></th>
							<th>Username<hr></th>
							<th>Name<hr></th>
							<th>Email<hr></th>
							<th>Balance<hr></th>
						</tr>";
				for($i=0; $i<$rows; $i++)
				{
					$row = mysqli_fetch_array($result);
					echo "<tr>";
					echo "<td>
							<label class='control control--checkbox'>
								<input type='checkbox' name='cb_".$i."' value='".$row[0]."' />
								<div class='control__indicator'></div>
							</label>
						</td>";
					$j;
					for($j=0; $j<3; $j++)
						echo "<td>".$row[$j]."</td>";
					echo "<td>Rs.".$row[$j]."</td>";
					echo "</tr>";
				}
				echo "</table><br /><br />";
				echo "<div style='float: right;'>";
				
				echo "<input type='submit' value='Confirm Verification' name='l_confirm' />&nbsp;&nbsp;&nbsp;";
				echo "<input type='submit' value='Reject' name='l_delete' />";
				echo "</div>";
				echo "</form>";
			}
			if($feedback) echo $feedback;
		?>
	</body>
</html>