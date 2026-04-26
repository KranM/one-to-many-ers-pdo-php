<?php require_once 'core/dbConfig.php'; ?>
<?php require_once 'core/models.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
	<link rel="stylesheet" href="styles.css">
</head>
<body>
	<?php $getJobByID = getJobByID($pdo, $_GET['job_id']); ?>
	<h1>Are you sure you want to delete this job?</h1>
	<div class="container" style="border-style: solid; height: 500px;">
		<h2>Device Name: <?php echo $getJobByID['device_name'] ?></h2>
		<h2>Status: <?php echo $getJobByID['status'] ?></h2>
		<h2>Issue Description: <?php echo $getJobByID['issue_description'] ?></h2>
        <h2>Repair Cost: PHP <?php echo $getJobByID['cost'] ?></h2>
		<h2>Assigned Technician: <?php echo $getJobByID['assigned_technician'] ?></h2>
		<h2>Date Added: <?php echo $getJobByID['date_added'] ?></h2>
		<h2>Date Completed: <?php echo $getJobByID['date_completed'] ?></h2>

		<div class="deleteBtn" style="float: right; margin-right: 10px;">
			<form action="core/handleForms.php?job_id=<?php echo $_GET['job_id']; ?>&technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
				<input type="submit" name="deleteJobBtn" value="Delete">
			</form>			
		</div>	
	</div>
</body>
</html>