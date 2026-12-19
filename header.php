<?php
$root_prefix = ( file_exists('css/header_style.css') ) ? '' : '../';
?>
<html>
	<head>
		<link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap">
		<link rel="stylesheet" type="text/css" href="<?php echo $root_prefix; ?>css/header_style.css" />
	</head>
	<body>
		<header>
			<a href="<?php echo $root_prefix ?: './'; ?>">
				<div id="cd-logo">
					<img src="<?php echo $root_prefix; ?>img/ic_logo2.svg" alt="Logo" width="40" height="40" />
					<p>Library Management System</p>
				</div>
			</a>
		</header>
	</body>
</html>
