<?php
	 	session_start();
		$comUserName = isset($_SESSION['CompanyUserName']) ? $_SESSION['CompanyUserName'] : null;
		
		$comName = isset($_POST['comName']) ? $_POST['comName'] : "";
		$comType = isset($_POST['companyType']) ? $_POST['companyType'] : "";
		$pos = isset($_POST['pos']) ? $_POST['pos'] : "";
		$local = isset($_POST['local']) ? $_POST['local'] : "";
		$town = isset($_POST['town']) ? $_POST['town'] : "";
		$monthlyOrdaily = isset($_POST['monthlyOrdaily']) ? $_POST['monthlyOrdaily'] : "";
		$salary = isset($_POST['salary']) ? (int)$_POST['salary'] : "";
		$job_requirements = isset($_POST['jobRequirements']) ? $_POST['jobRequirements'] : "";
		$working_hours = isset($_POST['workingHours']) ? $_POST['workingHours'] : "";
		$fromAge = isset($_POST['fromAge']) ? (int)$_POST['fromAge'] : "";
		$toAge = isset($_POST['toAge']) ? (int)$_POST['toAge'] : "";
		
		$jobPhotoName = $_FILES["photo"]["name"];
		$jobPhotoLocation = "./Photo/Jobs/" . $jobPhotoName;
		
		$Com_Acc_Id = 0;
		
			$conn = new mysqli("localhost", "root", "root", "job_seeker");
			$selectQuery = "select * from company_account where Com_User_Name='$comUserName'";
			
			$ResultSet  = $conn->query($selectQuery);
			if($rs = $ResultSet->fetch_assoc())
			{
				$Com_Acc_Id = $rs['Com_Acc_Id'];
			}
			else
			{
				$Com_Acc_Id = 0;
			}
			
			$insertQuery="insert into jobs(Company_Name, Company_type, Position, Location, township, monthlyOrdaily, salary, job_requirements, working_hours, Com_Acc_Id, minAge, maxAge, photoLocation) values ('$comName', '$comType', '$pos', '$local', '$town', '$monthlyOrdaily', $salary, '$job_requirements', '$working_hours', $Com_Acc_Id, $fromAge, $toAge, '$jobPhotoLocation')";
			$conn->query($insertQuery);
		
			if ($conn->affected_rows > 0)
				{
					if(!file_exists('.'.$jobPhotoLocation))
					{
						move_uploaded_file($_FILES["photo"]["tmp_name"], '.'.$jobPhotoLocation);
					}

				}

			header("Location: ../company_home.php");

?>