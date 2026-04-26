<?php 

require_once 'dbConfig.php'; 
require_once 'models.php';

if (isset($_POST['insertTechnicianBtn'])) {
	$query = insertTechnician($pdo, $_POST['username'], $_POST['firstName'], 
		$_POST['lastName'], $_POST['dateOfBirth'], $_POST['specialization']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Insertion failed";
	}
}

if (isset($_POST['editTechnicianBtn'])) {
	$query = updateTechnician($pdo, $_POST['firstName'], $_POST['lastName'], 
		$_POST['dateOfBirth'], $_POST['specialization'], $_GET['technician_id']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Edit failed";
	}
}

if (isset($_POST['deleteTechnicianBtn'])) {
	$query = deleteTechnician($pdo, $_GET['technician_id']);

	if ($query) {
		header("Location: ../index.php");
	}
	else {
		echo "Deletion failed";
	}
}

if (isset($_POST['insertNewJobBtn'])) {
	$query = insertJob($pdo, $_POST['deviceName'], $_POST['status'], $_POST['issueDescription'], $_POST['cost'], $_GET['technician_id']);

	if ($query) {
		header("Location: ../viewjobs.php?technician_id=" .$_GET['technician_id']);
	}
	else {
		echo "Insertion failed";
	}
}

if (isset($_POST['editJobBtn'])) {
	$query = updateJob($pdo, $_POST['deviceName'], $_POST['status'], $_POST['issueDescription'], $_POST['cost'], $_GET['job_id']);

	if ($query) {
		header("Location: ../viewjobs.php?technician_id=" .$_GET['technician_id']);
	}
	else {
		echo "Update failed";
	}
}

if (isset($_POST['deleteJobBtn'])) {
	$query = deleteJob($pdo, $_GET['job_id']);

	if ($query) {
		header("Location: ../viewjobs.php?technician_id=" .$_GET['technician_id']);
	}
	else {
		echo "Deletion failed";
	}
}

?>