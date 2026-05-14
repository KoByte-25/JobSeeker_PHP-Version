<?php
		$rid = isset($_GET['rid']) ? (int)$_GET['rid'] : 0;

		$comname = isset($_GET['comname']) ? $_GET['comname'] : '';
		$caid = isset($_GET['caid']) ? (int)$_GET['caid'] : 0;	
			
			
                $conn = new mysqli("localhost", "root", "root", "job_seeker");
				
				$deleteQuery = "delete from recommend where rid=$rid";
				
				$conn->query($deleteQuery);
				
				header("Location: ../viewjobs.php?comname=$comname&caid=$caid");	

?>
