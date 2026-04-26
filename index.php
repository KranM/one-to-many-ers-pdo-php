<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Electronics Repair System</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<h1>Welcome To Electronics Repair System.</h1>

    <h2>Add New Technician:</h2>
	<form action="core/handleForms.php" method="POST">
		<p>
			<label for="firstName">Username</label> 
			<input type="text" name="username">
		</p>
		<p>
			<label for="firstName">First Name</label> 
			<input type="text" name="firstName">
		</p>
		<p>
			<label for="firstName">Last Name</label> 
			<input type="text" name="lastName">
		</p>
		<p>
			<label for="firstName">Date of Birth</label> 
			<input type="date" name="dateOfBirth">
		</p>
		<p>
			<label for="firstName">Specialization</label> 
			<input type="text" name="specialization">
			<input type="submit" name="insertTechnicianBtn">
		</p>
	</form>
	<?php $getAllTechnicians = getAllTechnicians($pdo); ?>
	<?php foreach ($getAllTechnicians as $row) { ?>
	<div class="container" style="border-style: solid; width: 50%; height: 300px; margin-top: 20px;">
		<h3>Username: <?php echo $row['username']; ?></h3>
		<h3>FirstName: <?php echo $row['first_name']; ?></h3>
		<h3>LastName: <?php echo $row['last_name']; ?></h3>
		<h3>Date Of Birth: <?php echo $row['date_of_birth']; ?></h3>
		<h3>Specialization: <?php echo $row['specialization']; ?></h3>
		<h3>Date Added: <?php echo $row['date_added']; ?></h3>

		<div class="editAndDelete" style="float: right; margin-right: 20px;">
			<a href="viewjobs.php?technician_id=<?php echo $row['technician_id']; ?>">View</a>
			<a href="edittechnician.php?technician_id=<?php echo $row['technician_id']; ?>">Edit</a>
			<a href="deletetechnician.php?technician_id=<?php echo $row['technician_id']; ?>">Delete</a>
		</div>
	</div> 
	<?php } ?>
</body>
</html>