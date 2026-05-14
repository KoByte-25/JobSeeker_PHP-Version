<?php
		$job_Id = isset($_GET['job_Id']) ? (int)$_GET['job_Id'] : 0;
		$conn = new mysqli("localhost", "root", "root", "job_seeker");
			
			$deleteQuery = "delete from jobs where Job_Id=$job_Id";
			$conn->query($deleteQuery);
			
            session_start();
			$comUserName = isset($_SESSION['CompanyUserName']) ? $_SESSION['CompanyUserName'] : null;
			header("Location: ../company_home.php?CompanyUserName=$comUserName");

?>
