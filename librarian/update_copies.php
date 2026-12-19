<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "verify_librarian.php";
	require "header_librarian.php";

	$feedback = "";
	if(isset($_POST['b_add']))
	{
		$query = $con->prepare("SELECT isbn FROM book WHERE isbn = ?;");
		$query->bind_param("s", $_POST['b_isbn']);
		$query->execute();
		if(mysqli_num_rows($query->get_result()) != 1)
			$feedback = error_with_field("Invalid ISBN", "b_isbn");
		else
		{
			$query = $con->prepare("UPDATE book SET copies = copies + ? WHERE isbn = ?;");
			$copies_to_add = (int)$_POST['b_copies'];
			$query->bind_param("is", $copies_to_add, $_POST['b_isbn']);
			if(!$query->execute())
				die(error_without_field("ERROR: Couldn\'t update book copies"));
			$feedback = success("Number of book copies has been updated");
		}
	}

	$booksList = mysqli_query($con, "SELECT isbn, title, copies FROM book ORDER BY title;");
?>

<html>
	<head>
		<title>LMS — Update Book Copies</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css" />
		<link rel="stylesheet" type="text/css" href="../css/form_styles.css" />
		<link rel="stylesheet" href="css/update_copies_style.css">
	</head>
	<body>
		<form class="cd-form" method="POST" action="#">
			<legend>Update Book Copies</legend>
			<p style="margin:-1rem 0 2rem 0; color:#64748b; font-size:1.4rem;">Select or type a book's ISBN below to add new copies to inventory.</p>
			
				<div class="error-message" id="error-message">
					<p id="error"></p>
				</div>
				
				<div class="icon">
					<input class="b-isbn" type="text" name="b_isbn" id="b_isbn" list="isbn_list" placeholder="Book ISBN (click or type to search books)" required />
					<datalist id="isbn_list">
						<?php
						if ($booksList) {
							while ($b = mysqli_fetch_assoc($booksList)) {
								$bIsbn = htmlspecialchars($b['isbn']);
								$bTitle = htmlspecialchars($b['title']);
								$bCopies = (int)$b['copies'];
								echo "<option value='".$bIsbn."'>".$bTitle." (Current stock: ".$bCopies.")</option>";
							}
						}
						?>
					</datalist>
				</div>
					
				<div class="icon">
					<input class="b-copies" type="number" name="b_copies" min="1" placeholder="Copies to add" required />
				</div>
						
				<input type="submit" name="b_add" value="Update Book Copies" style="width:100%;" />
		</form>
		<?php if($feedback) echo $feedback; ?>
	</body>
</html>
