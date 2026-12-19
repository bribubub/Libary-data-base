<?php
	require "../db_connect.php";
	require "verify_librarian.php";
	require "header_librarian.php";

	// Fetch live KPI counts
	$resBooks = mysqli_query($con, "SELECT COUNT(*) AS titles, COALESCE(SUM(copies), 0) AS total_copies FROM book;");
	$rowBooks = mysqli_fetch_assoc($resBooks);
	$totalTitles = (int)$rowBooks['titles'];
	$totalCopies = (int)$rowBooks['total_copies'];

	$resMembers = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM member;");
	$totalMembers = (int)mysqli_fetch_assoc($resMembers)['cnt'];

	$resIssued = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM book_issue_log;");
	$totalIssued = (int)mysqli_fetch_assoc($resIssued)['cnt'];

	$resPendReq = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM pending_book_requests;");
	$pendingRequests = (int)mysqli_fetch_assoc($resPendReq)['cnt'];

	$resPendReg = mysqli_query($con, "SELECT COUNT(*) AS cnt FROM pending_registrations;");
	$pendingRegistrations = (int)mysqli_fetch_assoc($resPendReg)['cnt'];
?>

<html>
	<head>
		<title>LMS — Librarian Dashboard</title>
		<link rel="stylesheet" type="text/css" href="../css/global_styles.css" />
		<link rel="stylesheet" type="text/css" href="css/home_style.css" />
	</head>
	<body>
		<div class="dashboard-wrapper">
			<div class="dashboard-welcome">
				<div>
					<h1>Librarian Dashboard</h1>
					<p>Overview of library inventory, member activity, and pending approvals.</p>
				</div>
			</div>

			<!-- Live KPI Summary Bar -->
			<div class="kpi-grid">
				<div class="kpi-card">
					<span class="kpi-label">Book Titles</span>
					<span class="kpi-value"><?php echo number_format($totalTitles); ?></span>
					<span class="kpi-sub"><?php echo number_format($totalCopies); ?> total copies in stock</span>
				</div>

				<div class="kpi-card">
					<span class="kpi-label">Active Members</span>
					<span class="kpi-value"><?php echo number_format($totalMembers); ?></span>
					<span class="kpi-sub">Verified library accounts</span>
				</div>

				<div class="kpi-card">
					<span class="kpi-label">Books Issued</span>
					<span class="kpi-value"><?php echo number_format($totalIssued); ?></span>
					<span class="kpi-sub">Currently borrowed</span>
				</div>

				<div class="kpi-card <?php echo $pendingRequests > 0 ? 'kpi-alert' : ''; ?>">
					<span class="kpi-label">Book Requests</span>
					<span class="kpi-value"><?php echo number_format($pendingRequests); ?></span>
					<span class="kpi-sub"><?php echo $pendingRequests > 0 ? 'Awaiting approval' : 'All caught up'; ?></span>
				</div>

				<div class="kpi-card <?php echo $pendingRegistrations > 0 ? 'kpi-alert' : ''; ?>">
					<span class="kpi-label">New Signups</span>
					<span class="kpi-value"><?php echo number_format($pendingRegistrations); ?></span>
					<span class="kpi-sub"><?php echo $pendingRegistrations > 0 ? 'Pending verification' : 'No pending signups'; ?></span>
				</div>
			</div>

			<h2 class="section-heading">Quick Actions &amp; Management</h2>
			<div id="allTheThings">
				<a class="action-card" href="display_books.php">
					<div>
						<h3>Display Available Books</h3>
						<p>Browse and search the complete library catalog with live category filters.</p>
					</div>
					<span class="action-link">View Catalog &rarr;</span>
				</a>

				<a class="action-card" href="insert_book.php">
					<div>
						<h3>Insert New Book Record</h3>
						<p>Register a new book title, ISBN, category, price, and initial stock count.</p>
					</div>
					<span class="action-link">Add Book &rarr;</span>
				</a>

				<a class="action-card" href="update_copies.php">
					<div>
						<h3>Update Copies of a Book</h3>
						<p>Quickly select an existing book and add newly arrived copies to inventory.</p>
					</div>
					<span class="action-link">Update Stock &rarr;</span>
				</a>

				<a class="action-card" href="delete_book.php">
					<div>
						<h3>Delete Book Records</h3>
						<p>Search and remove discontinued or obsolete book records from the catalog.</p>
					</div>
					<span class="action-link">Manage Removals &rarr;</span>
				</a>

				<a class="action-card" href="pending_book_requests.php">
					<div>
						<div class="action-card-header">
							<h3>Pending Book Requests</h3>
							<?php if ($pendingRequests > 0) { ?>
								<span class="action-badge"><?php echo $pendingRequests; ?> Pending</span>
							<?php } ?>
						</div>
						<p>Review, approve, or reject member requests to borrow books.</p>
					</div>
					<span class="action-link">Review Requests &rarr;</span>
				</a>

				<a class="action-card" href="pending_registrations.php">
					<div>
						<div class="action-card-header">
							<h3>Pending Registrations</h3>
							<?php if ($pendingRegistrations > 0) { ?>
								<span class="action-badge"><?php echo $pendingRegistrations; ?> Pending</span>
							<?php } ?>
						</div>
						<p>Verify new member applications and initial security deposits.</p>
					</div>
					<span class="action-link">Verify Members &rarr;</span>
				</a>

				<a class="action-card" href="update_balance.php">
					<div>
						<h3>Update Member Balance</h3>
						<p>Top up a member's account balance or restore suspended accounts.</p>
					</div>
					<span class="action-link">Add Balance &rarr;</span>
				</a>

				<a class="action-card" href="due_handler.php">
					<div>
						<h3>Today's Reminders</h3>
						<p>Check overdue issued books and dispatch automated email reminders.</p>
					</div>
					<span class="action-link">Run Due Check &rarr;</span>
				</a>
			</div>
		</div>
	</body>
</html>
