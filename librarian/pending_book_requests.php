<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "verify_librarian.php";
	require "header_librarian.php";
?>

<html>
	<head>
		<title>LMS — Pending Book Requests</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/form_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/custom_checkbox_style.css">
		<link rel="stylesheet" type="text/css" href="css/pending_book_requests_style.css">
	</head>
	<body>
		<?php
			$header = 'From: <noreply@library.com>' . "\r\n";
			$feedback = "";

			if(isset($_POST['l_grant']))
			{
				$requests = 0;
				foreach($_POST as $key => $val)
				{
					if(strpos($key, 'cb_') === 0)
					{
						$request_id = (int)$val;
						$query = $con->prepare("SELECT member, book_isbn FROM pending_book_requests WHERE request_id = ?;");
						$query->bind_param("i", $request_id);
						$query->execute();
						$resultRow = mysqli_fetch_array($query->get_result());
						if(!$resultRow) continue;
						$member = $resultRow[0];
						$isbn = $resultRow[1];
						$query = $con->prepare("INSERT INTO book_issue_log(member, book_isbn) VALUES(?, ?);");
						$query->bind_param("ss", $member, $isbn);
						if(!$query->execute())
							die(error_without_field("ERROR: Couldn\'t issue book"));
						$requests++;
						
						$query = $con->prepare("SELECT email FROM member WHERE username = ?;");
						$query->bind_param("s", $member);
						$query->execute();
						$to = mysqli_fetch_array($query->get_result())[0];
						$subject = "Book has been issued";
						
						$query = $con->prepare("SELECT title FROM book WHERE isbn = ?;");
						$query->bind_param("s", $isbn);
						$query->execute();
						$title = mysqli_fetch_array($query->get_result())[0];
						
						$query = $con->prepare("SELECT due_date FROM book_issue_log WHERE member = ? AND book_isbn = ?;");
						$query->bind_param("ss", $member, $isbn);
						$query->execute();
						$due_date = mysqli_fetch_array($query->get_result())[0];
						$message = "The book '".$title."' with ISBN ".$isbn." has been issued to your account. The due date to return the book is ".$due_date.".";
						
						@mail($to, $subject, $message, $header);
					}
				}
				if($requests > 0)
					$feedback = success("Granted Successfully! ".$requests." requests");
				else
					$feedback = error_without_field("No request selected");
			}
			
			if(isset($_POST['l_reject']))
			{
				$requests = 0;
				foreach($_POST as $key => $val)
				{
					if(strpos($key, 'cb_') === 0)
					{
						$request_id = (int)$val;
						$query = $con->prepare("SELECT member, book_isbn FROM pending_book_requests WHERE request_id = ?;");
						$query->bind_param("i", $request_id);
						$query->execute();
						$resultRow = mysqli_fetch_array($query->get_result());
						if(!$resultRow) continue;
						$requests++;
						$member = $resultRow[0];
						$isbn = $resultRow[1];
						
						$query = $con->prepare("SELECT email FROM member WHERE username = ?;");
						$query->bind_param("s", $member);
						$query->execute();
						$to = mysqli_fetch_array($query->get_result())[0];
						$subject = "Book issue rejected";
						
						$query = $con->prepare("SELECT title FROM book WHERE isbn = ?;");
						$query->bind_param("s", $isbn);
						$query->execute();
						$title = mysqli_fetch_array($query->get_result())[0];
						$message = "Your request for issuing the book '".$title."' with ISBN ".$isbn." has been rejected. You can request the book again or visit a librarian for further information.";
						
						$query = $con->prepare("DELETE FROM pending_book_requests WHERE request_id = ?");
						$query->bind_param("i", $request_id);
						if(!$query->execute())
							die(error_without_field("ERROR: Couldn\'t delete values"));
						
						@mail($to, $subject, $message, $header);
					}
				}
				if($requests > 0)
					$feedback = success("Successfully deleted ".$requests." requests");
				else
					$feedback = error_without_field("No request selected");
			}

			$query = $con->prepare("SELECT P.request_id, P.member, P.book_isbn, P.time, B.title, B.copies FROM pending_book_requests P LEFT JOIN book B ON P.book_isbn = B.isbn ORDER BY P.time ASC;");
			$query->execute();
			$result = $query->get_result();
			$rows = mysqli_num_rows($result);
			if($rows == 0)
			{
				echo "<div class='cd-form'>
						<div class='error-message' id='error-message'><p id='error'></p></div>
						<div style='text-align:center; padding: 2.4rem 1rem;'>
							<h2 style='margin:0 0 0.6rem 0; color:#0f172a;'>No Pending Book Requests</h2>
							<p style='margin:0; color:#64748b;'>All member borrow requests have been processed.</p>
						</div>
					</div>";
			}
			else
			{
				echo "<form class='cd-form' method='POST' action='#'>";
				echo "<legend>Pending Book Requests</legend>";
				echo "<div class='error-message' id='error-message'>
						<p id='error'></p>
					</div>";
				echo "<table width='100%' cellpadding=10 cellspacing=10>
						<thead><tr>
							<th style='width:48px;'></th>
							<th>Member<hr></th>
							<th>Book Title<hr></th>
							<th>ISBN<hr></th>
							<th>Requested At<hr></th>
						</tr></thead><tbody>";
				for($i=0; $i<$rows; $i++)
				{
					$row = mysqli_fetch_assoc($result);
					$reqId = (int)$row['request_id'];
					$member = htmlspecialchars($row['member']);
					$isbn = htmlspecialchars($row['book_isbn']);
					$title = htmlspecialchars($row['title'] ?: 'Unknown Title');
					$time = htmlspecialchars($row['time']);

					echo "<tr>";
					echo "<td>
							<label class='control control--checkbox'>
								<input type='checkbox' name='cb_".$i."' value='".$reqId."' />
								<div class='control__indicator'></div>
							</label>
						</td>";
					echo "<td><strong>".$member."</strong></td>";
					echo "<td>".$title."</td>";
					echo "<td><span class='isbn-code'>".$isbn."</span></td>";
					echo "<td style='color:#64748b;'>".$time."</td>";
					echo "</tr>";
				}
				echo "</tbody></table>";
				echo "<div style='display:flex; justify-content:flex-end; gap:1.2rem; margin-top:2.4rem;'>";
				echo "<input type='submit' value='Reject Selected' name='l_reject' />";
				echo "<input type='submit' value='Approve &amp; Issue' name='l_grant'/>";
				echo "</div>";
				echo "</form>";
			}
			if($feedback) echo $feedback;
		?>
	</body>
</html>
