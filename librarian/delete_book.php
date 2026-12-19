<?php
    require "../db_connect.php";
    require "../message_display.php";
	require "verify_librarian.php";
	require "header_librarian.php";
?>

<html>
	<head>
		<title>LMS — Delete Book Records</title>
		<link rel="stylesheet" type="text/css" href="../member/css/home_style.css" />
        <link rel="stylesheet" type="text/css" href="../css/global_styles.css">
		<link rel="stylesheet" type="text/css" href="../css/custom_radio_button_style.css">
	</head>
	<body>

    <?php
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
						<p>There are no book records in the catalog to delete.</p>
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

				echo "<form class='cd-form' onsubmit='return false;'>";
				echo "<legend>Manage &amp; Delete Book Records</legend>";
				echo "<div class='error-message' id='error-message'>
						<p id='error'></p>
					</div>";

				echo "<div class='lms-toolbar'>
						<div class='lms-search-box'>
							<input type='text' id='bookSearch' class='lms-search-input' placeholder='Search book to remove by title, author, or ISBN...' oninput='filterDeleteCatalog()' />
						</div>
						<select id='categoryFilter' class='lms-filter-select' onchange='filterDeleteCatalog()'>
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
						<th>ISBN<hr></th>
						<th>Book Title<hr></th>
						<th>Author<hr></th>
						<th>Category<hr></th>
						<th>Price<hr></th>
                        <th>Copies<hr></th>
                        <th>Action<hr></th>
					</tr></thead><tbody>";
				foreach($books as $row)
				{
					$isbn = htmlspecialchars($row['isbn']);
					$title = htmlspecialchars($row['title']);
					$author = htmlspecialchars($row['author']);
					$cat = htmlspecialchars($row['category']);
					$price = (int)$row['price'];
					$copies = (int)$row['copies'];

					echo "<tr class='book-row' data-category='".$cat."'>
							<td><span class='isbn-code'>".$isbn."</span></td>
							<td><strong>".$title."</strong></td>
							<td>".$author."</td>
							<td><span class='badge badge-category'>".$cat."</span></td>
							<td><span class='price-tag'>Rs. ".number_format($price)."</span></td>
							<td><span class='badge badge-neutral'>".$copies." copies</span></td>
							<td>
								<a class='btn-danger-outline' href='dltbook.php?id=".urlencode($row['isbn'])."' onclick=\"return confirm('Are you sure you want to permanently remove \\'".$title."\\' (ISBN: ".$isbn.")?');\">Remove</a>
							</td>
						</tr>";
				}
				echo "</tbody></table>";
				echo "</form>";
			}
		?>

		<script>
		function filterDeleteCatalog() {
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
