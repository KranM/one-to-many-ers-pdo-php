<?php  

function insertTechnician($pdo, $username, $first_name, $last_name, 
	$date_of_birth, $specialization) {

	$sql = "INSERT INTO technicians (username, first_name, last_name, 
		date_of_birth, specialization) VALUES(?,?,?,?,?)";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$username, $first_name, $last_name, 
		$date_of_birth, $specialization]);

	if ($executeQuery) {
		return true;
	}
}

function updateTechnician($pdo, $first_name, $last_name, 
	$date_of_birth, $specialization, $technician_id) {

	$sql = "UPDATE technicians
				SET first_name = ?,
					last_name = ?,
					date_of_birth = ?, 
					specialization = ?
				WHERE technician_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$first_name, $last_name, 
		$date_of_birth, $specialization, $technician_id]);
	
	if ($executeQuery) {
		return true;
	}

}

function deleteTechnician($pdo, $technician_id) {
	$deleteTechJobs = "DELETE FROM repair_jobs WHERE technician_id = ?";
	$deleteStmt = $pdo->prepare($deleteTechJobs);
	$executeDeleteQuery = $deleteStmt->execute([$technician_id]);

	if ($executeDeleteQuery) {
		$sql = "DELETE FROM technicians WHERE technician_id = ?";
		$stmt = $pdo->prepare($sql);
		$executeQuery = $stmt->execute([$technician_id]);

		if ($executeQuery) {
			return true;
		}
	}
}

function getAllTechnicians($pdo) {
	$sql = "SELECT * FROM technicians";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute();

	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function getTechnicianByID($pdo, $technician_id) {
	$sql = "SELECT * FROM technicians WHERE technician_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$technician_id]);

	if ($executeQuery) {
		return $stmt->fetch();
	}
}

function getJobsByTechnician($pdo, $technician_id) {
	$sql = "SELECT 
				repair_jobs.job_id AS job_id,
				repair_jobs.device_name AS device_name,
				repair_jobs.status AS status,
				repair_jobs.issue_description AS issue_description,
                repair_jobs.cost AS cost,
				repair_jobs.date_added AS date_added,
				repair_jobs.date_completed AS date_completed,
				CONCAT(technicians.first_name,' ',technicians.last_name) AS assigned_technician
			FROM repair_jobs
			JOIN technicians ON repair_jobs.technician_id = technicians.technician_id
			WHERE repair_jobs.technician_id = ? 
			GROUP BY repair_jobs.device_name;
			";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$technician_id]);
	if ($executeQuery) {
		return $stmt->fetchAll();
	}
}

function insertJob($pdo, $device_name, $status, $issue_description, $cost, $technician_id) {
	$sql = "INSERT INTO repair_jobs (device_name, status, issue_description, cost, technician_id) VALUES (?,?,?,?,?)";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$device_name, $status, $issue_description, $cost, $technician_id]);
	if ($executeQuery) {
		return true;
	}
}

function getJobByID($pdo, $job_id) {
	$sql = "SELECT 
				repair_jobs.job_id AS job_id,
				repair_jobs.device_name AS device_name,
				repair_jobs.status AS status,
				repair_jobs.issue_description AS issue_description,
                repair_jobs.cost AS cost,
				repair_jobs.date_added AS date_added,
				repair_jobs.date_completed AS date_completed,
				CONCAT(technicians.first_name,' ',technicians.last_name) AS assigned_technician
			FROM repair_jobs
			JOIN technicians ON repair_jobs.technician_id = technicians.technician_id
			WHERE repair_jobs.job_id  = ? 
			GROUP BY repair_jobs.device_name";

	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$job_id]);
	if ($executeQuery) {
		return $stmt->fetch();
	}
}

function updateJob($pdo, $device_name, $status, $issue_description, $cost, $job_id) {
	$sql = "UPDATE repair_jobs
			SET device_name = ?,
			    status = ?,
				issue_description = ?,
                cost = ?
			WHERE job_id = ?
			";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$device_name, $status, $issue_description, $cost, $job_id]);

	if ($executeQuery) {
		return true;
	}
}

function deleteJob($pdo, $job_id) {
	$sql = "DELETE FROM repair_jobs WHERE job_id = ?";
	$stmt = $pdo->prepare($sql);
	$executeQuery = $stmt->execute([$job_id]);
	if ($executeQuery) {
		return true;
	}
}

?>