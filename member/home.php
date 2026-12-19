<?php
	require "../db_connect.php";
	require "../message_display.php";
	require "verify_member.php";
	require "header_member.php";
?>

<html>
	<head>
		<title>LMS — Browse Available Books</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="css/home_style.css">
		<link rel="stylesheet" type="text/css" href="../css/custom_radio_button_style.css">
	</head>
	<body>
		<?php
			$feedback = "";
			if(isset($_POST['m_request']))
			{
				if(empty($_POST['rd_book']))
					$feedback = error_without_field("Please select a book to issue");
				else
				{
					$query = $con->prepare("SELECT copies FROM book WHERE isbn = ?;");
					$query->bind_param("s", $_POST['rd_book']);
					$query->execute();
					$copies = mysqli_fetch_array($query->get_result())[0];
					if($copies == 0)
						$feedback = error_without_field("No copies of the selected book are available");
					else
					{
						$query = $con->prepare("SELECT request_id FROM pending_book_requests WHERE member = ?;");
						$query->bind_param("s", $_SESSION['username']);
						$query->execute();
						if(mysqli_num_rows($query->get_result()) == 1)
							$feedback = error_without_field("You can only request one book at a time");
						else
						{
							$query = $con->prepare("SELECT book_isbn FROM book_issue_log WHERE member = ?;");
							$query->bind_param("s", $_SESSION['username']);
							$query->execute();
							$result = $query->get_result();
							if(mysqli_num_rows($result) >= 3)
								$feedback = error_without_field("You cannot issue more than 3 books at a time");
							else
							{
								$rows = mysqli_num_rows($result);
								for($i=0; $i<$rows; $i++)
									if(strcmp(mysqli_fetch_array($result)[0], $_POST['rd_book']) == 0)
										break;
								if($i < $rows)
									$feedback = error_without_field("You have already issued a copy of this book");
								else
								{
									$query = $con->prepare("SELECT balance FROM member WHERE username = ?;");
									$query->bind_param("s", $_SESSION['username']);
									$query->execute();
									$memberBalance = mysqli_fetch_array($query->get_result())[0];
									
									$query = $con->prepare("SELECT price FROM book WHERE isbn = ?;");
									$query->bind_param("s", $_POST['rd_book']);
									$query->execute();
									$bookPrice = mysqli_fetch_array($query->get_result())[0];
									if($memberBalance < $bookPrice)
										$feedback = error_without_field("You do not have sufficient balance to issue this book");
									else
									{
										$query = $con->prepare("INSERT INTO pending_book_requests(member, book_isbn) VALUES(?, ?);");
										$query->bind_param("ss", $_SESSION['username'], $_POST['rd_book']);
										if(!$query->execute())
											$feedback = error_without_field("ERROR: Couldn\'t request book");
										else
											$feedback = success("Selected book has been requested. Soon you'll be notified when the book is issued to your account!");
									}
								}
							}
						}
					}
				}
			}

			$query = $con->prepare("SELECT * FROM book ORDER BY title");
			$query->execute();
			$result = $query->get_result();
			if(!$result)
				die("ERROR: Couldn't fetch books");
			$rows = mysqli_num_rows($result);
			if($rows == 0)
			{
				echo "<div class='empty-state-card'>
						<h2>No Books Available</h2>
						<p>There are currently no books in the library catalog.</p>
					</div>";
			}
			else
			{
				$books = array();
				$categories = array();
				for($i=0; $i<$rows; $i++)
				{
					$r = mysqli_fetch_assoc($result);
					$books[] = $r;
					$categories[$r['category']] = true;
				}
				ksort($categories);

				echo "<form class='cd-form' method='POST' action='#'>";
				echo "<legend>Browse &amp; Request Available Books</legend>";
				echo "<div class='error-message' id='error-message'>
						<p id='error'></p>
					</div>";

				echo "<div class='lms-toolbar'>
						<div class='lms-search-box'>
							<input type='text' id='bookSearch' class='lms-search-input' placeholder='Search books by title, author, or ISBN...' oninput='filterMemberCatalog()' />
						</div>
						<select id='categoryFilter' class='lms-filter-select' onchange='filterMemberCatalog()'>
							<option value=''>All Categories</option>";
				foreach(array_keys($categories) as $cat)
				{
					$safeCat = htmlspecialchars($cat);
					echo "<option value='".$safeCat."'>".$safeCat."</option>";
				}
				echo "	</select>
						<span class='lms-count-badge' id='bookCountBadge'>Showing ".$rows." of ".$rows." books</span>
					</div>";

				echo "<table id='booksTable' width='100%' cellpadding=10 cellspacing=10>";
				echo "<thead><tr>
						<th style='width:48px;'></th>
						<th>ISBN<hr></th>
						<th>Book Title<hr></th>
						<th>Author<hr></th>
						<th>Category<hr></th>
						<th>Security Deposit<hr></th>
						<th>Availability<hr></th>
					</tr></thead><tbody>";
				foreach($books as $row)
				{
					$isbn = htmlspecialchars($row['isbn']);
					$title = htmlspecialchars($row['title']);
					$author = htmlspecialchars($row['author']);
					$cat = htmlspecialchars($row['category']);
					$price = (int)$row['price'];
					$copies = (int)$row['copies'];
					$stockBadge = $copies > 0
						? "<span class='badge badge-success'>".$copies." Available</span>"
						: "<span class='badge badge-danger'>Out of Stock</span>";

					echo "<tr class='book-row book-row-clickable' data-category='".$cat."' onclick=\"var rb=this.querySelector('input[type=radio]'); if(rb) rb.checked=true;\">
							<td>
								<label class='control control--radio' onclick='event.stopPropagation();'>
									<input type='radio' name='rd_book' value='".$isbn."' />
									<div class='control__indicator'></div>
								</label>
							</td>
							<td><span class='isbn-code'>".$isbn."</span></td>
							<td><strong>".$title."</strong></td>
							<td>".$author."</td>
							<td><span class='badge badge-category'>".$cat."</span></td>
							<td><span class='price-tag'>Rs. ".number_format($price)."</span></td>
							<td>".$stockBadge."</td>
						</tr>";
				}
				echo "</tbody></table>";
				echo "<div style='margin-top:2.4rem; overflow:hidden;'>
						<input type='submit' name='m_request' value='Request Selected Book' />
					</div>";
				echo "</form>";
			}
			if($feedback) echo $feedback;
		?>

		<script>
		function filterMemberCatalog() {
			var searchInput = document.getElementById('bookSearch');
			var categorySelect = document.getElementById('categoryFilter');
			if (!searchInput || !categorySelect) return;
			var q = searchInput.value.toLowerCase();
			var cat = categorySelect.value.toLowerCase();
			var rows = document.querySelectorAll('#booksTable tbody tr.book-row');
			var visible = 0;
			rows.forEach(function(row) {
				var text = row.textContent.toLowerCase();
				var rowCat = (row.getAttribute('data-category') || '').toLowerCase();
				var matchQuery = !q || text.indexOf(q) !== -1;
				var matchCat = !cat || rowCat === cat;
				if (matchQuery && matchCat) {
					row.style.display = '';
					visible++;
				} else {
					row.style.display = 'none';
				}
			});
			var badge = document.getElementById('bookCountBadge');
			if (badge) {
				badge.textContent = 'Showing ' + visible + ' of ' + rows.length + ' books';
			}
		}
		</script>
	</body>
</html>
