<?php
        $cusid = isset($_GET['cusid']) ? (int)$_GET['cusid'] : 0;
        $today = date('Y-m-d');		
		
		$conn = new mysqli("localhost", "root", "root", "job_seeker");
			
			$updateQuery = "update customer set reported=1, reportedSince='$today', reportedCount=reportedCount + 1 where Cus_Id=$cusid";
						
			$conn->query($updateQuery);
			header("Location: ../company_home.php");
			
?>
