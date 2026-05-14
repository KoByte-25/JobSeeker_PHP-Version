<?php
		$cName = isset($_POST['cName']) ? $_POST['cName'] : '';
		$add = isset($_POST['add']) ? $_POST['add'] : '';
		$lin = isset($_POST['lin']) ? $_POST['lin'] : '';
		$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

		$comname = isset($_POST['comname']) ? $_POST['comname'] : '';
		$caid = isset($_POST['caid']) ? (int)$_POST['caid'] : 0;
		
			
			
                $conn = new mysqli("localhost", "root", "root", "job_seeker");
				
				$insertQuery = "insert into recommend(className, location, fblink, job_id) values('$cName', '$add', '$lin', $id)";
				
				$conn->query($insertQuery);
				
				header("Location: ../viewjobs.php?comname=$comname&caid=$caid");	

?>

