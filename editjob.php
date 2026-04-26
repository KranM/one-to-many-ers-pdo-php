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
	<a href="viewjobs.php?technician_id=<?php echo $_GET['technician_id']; ?>">
	View The Repair Jobs</a>
	<h1>Edit the job</h1>
	<?php $getJobByID = getJobByID($pdo, $_GET['job_id']); ?>
	<form action="core/handleForms.php?job_id=<?php echo $_GET['job_id']; ?>
	&technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
		<p>
			<label for="deviceName">Device Name</label> 
			<input type="text" name="deviceName" 
			value="<?php echo $getJobByID['device_name']; ?>">
		</p>
		<p>
			<label for="status">Status</label> 
			<input type="text" name="status" 
			value="<?php echo $getJobByID['status']; ?>">
		</p>
		<p>
			<label for="issueDescription">Issue Description</label> 
			<input type="text" name="issueDescription" 
			value="<?php echo $getJobByID['issue_description']; ?>">
		</p>
        <p>
			<label for="cost">Repair Cost (PHP)</label> 
			<input type="number" step="0.01" name="cost" 
			value="<?php echo $getJobByID['cost']; ?>">
			<input type="submit" name="editJobBtn">
		</p>
	</form>
</body>
</html>