<?php
	require "../db_connect.php";
	require "verify_librarian.php";
	require "header_librarian.php";
?>

<html>
	<head>
		<title>LMS — Today's Reminders</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css" />
	</head>
	<body>
	<div class="empty-state-card">
	<?php
		$query = "CALL generate_due_list();";
		$result = mysqli_query($con, $query);
		$rows = $result ? mysqli_num_rows($result) : 0;
		
		if($rows > 0)
		{
			$successfulEmails = 0;
			$idArray = array();
			$header = 'From: <noreply@library.com>' . "\r\n";
			$subject = "Return your book today";
			$query = "";
		
			for($i=0; $i<$rows; $i++)
			{
				$row = mysqli_fetch_array($result);
				$to = $row[1];
				$message = "This is a reminder to return the book '".$row[3]."' with ISBN ".$row[2]." to the library.";
				if(@mail($to, $subject, $message, $header) != FALSE)
				{
					$idArray[] = (int)$row[0];
					$successfulEmails++;
				}
			}
			
			mysqli_next_result($con);
			
			foreach($idArray as $issue_id)
			{
				$query = $con->prepare("UPDATE book_issue_log SET last_reminded = CURRENT_DATE WHERE issue_id = ?;");
				$query->bind_param("i", $issue_id);
				$query->execute();
			}
			
			if($successfulEmails > 0)
			{
				echo "<h2>Successfully Notified ".$successfulEmails." Members</h2>";
				echo "<p>Overdue reminder emails have been dispatched and logged for today.</p>";
			}
			else
			{
				echo "<h2>Reminder Dispatch Failed</h2>";
				echo "<p>Found ".$rows." overdue record(s), but the local mail server could not send emails.</p>";
			}
		}
		else
		{
			echo "<h2>No Pending Reminders for Today</h2>";
			echo "<p>All borrowed books are either within their due dates or have already been reminded.</p>";
		}
	?>
	</div>
	</body>
</html>
