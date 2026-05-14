<?php
		$jid = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
		$cid = isset($_GET['cus_id']) ? (int)$_GET['cus_id'] : 0;

		$conn = new mysqli("localhost", "root", "root", "job_seeker");
			
			$deleteQuery = "delete from interview where job_id=$jid and cus_id=$cid";
			$conn->query($deleteQuery);
			
			header("Location: ../company_home.php");
			exit();

?>
