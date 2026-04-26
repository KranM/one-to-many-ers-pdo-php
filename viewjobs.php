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
	<a href="index.php">Return to home</a>
	<?php $getAllInfoByTechnicianID = getTechnicianByID($pdo, $_GET['technician_id']); ?>
	<h1>Username: <?php echo $getAllInfoByTechnicianID['username']; ?></h1>
	<h1>Add New Repair Job</h1>
	<form action="core/handleForms.php?technician_id=<?php echo $_GET['technician_id']; ?>" method="POST">
		<p>
			<label for="deviceName">Device Name</label> 
			<input type="text" name="deviceName">
		</p>
		<p>
			<label for="status">Status</label> 
			<input type="text" name="status">
		</p>
		<p>
			<label for="issueDescription">Issue Description</label> 
			<input type="text" name="issueDescription">
		</p>
        <p>
			<label for="cost">Repair Cost (PHP)</label> 
			<input type="number" step="0.01" name="cost">
			<input type="submit" name="insertNewJobBtn">
		</p>
	</form>

	<table style="width:100%; margin-top: 50px;">
	  <tr>
	    <th>Job ID</th>
	    <th>Device Name</th>
	    <th>Status</th>
	    <th>Issue Description</th>
        <th>Cost</th>
	    <th>Assigned Technician</th>
	    <th>Date Added</th>
	    <th>Date Completed</th>
	    <th>Action</th>
	  </tr>
	  <?php $getJobsByTechnician = getJobsByTechnician($pdo, $_GET['technician_id']); ?>
	  <?php foreach ($getJobsByTechnician as $row) { ?>
	  <tr>
	  	<td><?php echo $row['job_id']; ?></td>	  	
	  	<td><?php echo $row['device_name']; ?></td>	  	
	  	<td><?php echo $row['status']; ?></td>	  	
	  	<td><?php echo $row['issue_description']; ?></td>
        <td>PHP <?php echo $row['cost']; ?></td>	  	
	  	<td><?php echo $row['assigned_technician']; ?></td>	  	
	  	<td><?php echo $row['date_added']; ?></td>
	  	<td><?php echo $row['date_completed']; ?></td>
	  	<td>
	  		<a href="editjob.php?job_id=<?php echo $row['job_id']; ?>&technician_id=<?php echo $_GET['technician_id']; ?>">Edit</a>
	  		<a href="deletejob.php?job_id=<?php echo $row['job_id']; ?>&technician_id=<?php echo $_GET['technician_id']; ?>">Delete</a>
	  	</td>	  	
	  </tr>
	<?php } ?>
	</table>
</body>
</html>