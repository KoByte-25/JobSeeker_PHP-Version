<?php
		$applyId = isset($_GET['applyId']) ? (int)$_GET['applyId'] : 0;
		
			$conn = new mysqli("localhost", "root", "root", "job_seeker");

			$deleteQuery = "delete from apply where Apply_Id='$applyId'";
			$stmt = $conn->query($deleteQuery);
			header("Location: ../profile.php");
			exit;
			
?>
