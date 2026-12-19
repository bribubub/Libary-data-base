<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "verify_member.php";

	$return_scripts = "";
	if(isset($_POST['b_return']))
	{
		$books = 0;
		foreach($_POST as $key => $val)
		{
			if(strpos($key, 'cb_book') === 0)
			{
				$isbn = $val;
				$query = $con->prepare("SELECT due_date FROM book_issue_log WHERE member = ? AND book_isbn = ?;");
				$query->bind_param("ss", $_SESSION['username'], $isbn);
				$query->execute();
				$dueRow = mysqli_fetch_array($query->get_result());
				if(!$dueRow) continue;
				$due_date = $dueRow[0];
				
				$query = $con->prepare("SELECT DATEDIFF(CURRENT_DATE, ?);");
				$query->bind_param("s", $due_date);
				$query->execute();
				$days = (int)mysqli_fetch_array($query->get_result())[0];
				
				$query = $con->prepare("DELETE FROM book_issue_log WHERE member = ? AND book_isbn = ?;");
				$query->bind_param("ss", $_SESSION['username'], $isbn);
				if(!$query->execute())
					die(error_without_field("ERROR: Couldn\'t return the books"));
				
				if($days > 0)
				{
					$penalty = 5 * $days;
					$query = $con->prepare("SELECT price FROM book WHERE isbn = ?;");
					$query->bind_param("s", $isbn);
					$query->execute();
					$price = (int)mysqli_fetch_array($query->get_result())[0];
					if($price < $penalty)
						$penalty = $price;
					$query = $con->prepare("UPDATE member SET balance = balance - ? WHERE username = ?;");
					$query->bind_param("is", $penalty, $_SESSION['username']);
					$query->execute();
					$return_scripts .= '<script>
							document.getElementById("error").innerHTML += "A penalty of Rs. '.$penalty.' was charged for keeping book '.htmlspecialchars($isbn).' for '.$days.' days after the due date.<br />";
							document.getElementById("error-message").style.display = "block";
						</script>';
				}
				$books++;
			}
		}
		if($books > 0)
		{
			$return_scripts .= '<script>
					document.getElementById("success").innerHTML = "Successfully returned '.$books.' book(s). Your security deposit has been refunded.";
					document.getElementById("success-message").style.display = "block";
				</script>';
			$query = $con->prepare("SELECT balance FROM member WHERE username = ?;");
			$query->bind_param("s", $_SESSION['username']);
			$query->execute();
			
			$balance = (int)mysqli_fetch_array($query->get_result())[0];
			if($balance < 0)
			{
				header("Location: ../logout.php");
				exit;
			}
		}
		else
			$return_scripts .= error_without_field("Please select a book to return");
	}

	require "header_member.php";
?>

<html>
	<head>
		<title>LMS — My Issued Books</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/form_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/custom_checkbox_style.css">
		<link rel="stylesheet" type="text/css" href="css/my_books_style.css">
	</head>
	<body>
	
		<?php
			$query = $con->prepare("SELECT book_isbn, due_date, DATEDIFF(CURRENT_DATE, due_date) AS days_diff FROM book_issue_log WHERE member = ? ORDER BY due_date ASC;");
			$query->bind_param("s", $_SESSION['username']);
			$query->execute();
			$result = $query->get_result();
			$rows = mysqli_num_rows($result);
			if($rows == 0)
			{
				echo "<div class='cd-form'>
						<div class='success-message' id='success-message' style='display:none;'><p id='success'></p></div>
						<div class='error-message' id='error-message'><p id='error'></p></div>
						<div style='text-align:center; padding: 2.4rem 1rem;'>
							<h2 style='margin:0 0 0.6rem 0; color:#0f172a;'>No Issued Books Right Now</h2>
							<p style='margin:0 0 1.8rem 0; color:#64748b;'>You don't have any borrowed books checked out under your account.</p>
							<a href='home.php' style='display:inline-block; background:#2563eb; color:#fff; padding:1rem 2rem; border-radius:8px; font-weight:600; font-size:1.4rem;'>Browse Book Catalog &rarr;</a>
						</div>
					</div>";
			}
			else
			{
				echo "<form class='cd-form' method='POST' action='#'>";
				echo "<legend>My Issued Books</legend>";
				echo "<div class='success-message' id='success-message' style='display:none;'>
						<p id='success'></p>
					</div>";
				echo "<div class='error-message' id='error-message'>
						<p id='error'></p>
					</div>";
				echo"<table width='100%' cellpadding='10' cellspacing='10'>
						<thead><tr>
							<th style='width:48px;'></th>
							<th>ISBN<hr></th>
							<th>Book Title<hr></th>
							<th>Author<hr></th>
							<th>Category<hr></th>
							<th>Due Date &amp; Status<hr></th>
						</tr></thead><tbody>";
				for($i=0; $i<$rows; $i++)
				{
					$issueRow = mysqli_fetch_assoc($result);
					$isbn = $issueRow['book_isbn'];
					$due_date = $issueRow['due_date'];
					$daysDiff = (int)$issueRow['days_diff'];

					if($isbn != NULL)
					{
						$query = $con->prepare("SELECT title, author, category FROM book WHERE isbn = ?;");
						$query->bind_param("s", $isbn);
						$query->execute();
						$innerRow = mysqli_fetch_array($query->get_result());

						$safeIsbn = htmlspecialchars($isbn);
						$safeTitle = htmlspecialchars($innerRow[0]);
						$safeAuthor = htmlspecialchars($innerRow[1]);
						$safeCat = htmlspecialchars($innerRow[2]);
						$safeDue = htmlspecialchars($due_date);

						if ($daysDiff > 0) {
							$statusPill = "<span class='badge badge-danger'>Overdue by ".$daysDiff."d</span>";
						} elseif ($daysDiff === 0) {
							$statusPill = "<span class='badge badge-warning'>Due Today</span>";
						} else {
							$daysLeft = abs($daysDiff);
							$statusPill = "<span class='badge badge-success'>".$daysLeft."d remaining</span>";
						}

						echo "<tr>
								<td>
									<label class='control control--checkbox'>
										<input type='checkbox' name='cb_book".$i."' value='".$safeIsbn."'>
										<div class='control__indicator'></div>
									</label>
								</td>";
						echo "<td><span class='isbn-code'>".$safeIsbn."</span></td>";
						echo "<td><strong>".$safeTitle."</strong></td>";
						echo "<td>".$safeAuthor."</td>";
						echo "<td><span class='badge badge-category'>".$safeCat."</span></td>";
						echo "<td><span style='margin-right:8px; font-weight:500;'>".$safeDue."</span> ".$statusPill."</td>";
						echo "</tr>";
					}
				}
				echo "</tbody></table>";
				echo "<div style='margin-top:2.4rem; overflow:hidden;'>
						<input type='submit' name='b_return' value='Return Selected Books' />
					</div>";
				echo "</form>";
			}
			if($return_scripts) echo $return_scripts;
		?>
		
	</body>
</html>
