<?php require_once 'core/models.php'; ?>
<?php require_once 'core/dbConfig.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<h1>Are you sure you want to delete this user?</h1>
	<?php $getTechnicianByID = getTechnicianByID($pdo, $_GET['technician_id']); ?>
	<div class="container" style="border-style: solid; height: 400px;">
		<h2>Username: <?php echo $getTechnicianByID['username']; ?></h2>
		<h2>FirstName: <?php echo $getTechnicianByID['first_name']; ?></h2>
		<h2>LastName: <?php echo $getTechnicianByID['last_name']; ?></h2>
		<h2>Date Of Birth: <?php echo $getTechnicianByID['date_of_birth']; ?></h2>
		<h2>Specialization: <?php echo $getTechnicianByID['specialization']; ?></h2>
		<h2>Date Added: <?php echo $getTechnicianByID['date_added']; ?></h2>

		<div class="deleteBtn" style="float: right; margin-right: 10px;">
			<form action="core/handleForms.php?technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
				<input type="submit" name="deleteTechnicianBtn" value="Delete">
			</form>			
		</div>	

	</div>
</body>
</html>