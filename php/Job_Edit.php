<?php
		$pos = isset($_POST["pos"]) ? $_POST["pos"] : "";
		$local = isset($_POST["local"]) ? $_POST["local"] : "";
		$town = isset($_POST["town"]) ? $_POST["town"] : "";
		$salary = isset($_POST["salary"]) ? intval($_POST["salary"]) : 0;
		$job_requirements = isset($_POST["jobRequirements"]) ? $_POST["jobRequirements"] : "";
		$working_hours = isset($_POST["workingHours"]) ? $_POST["workingHours"] : "";
		$fromAge = isset($_POST["fromAge"]) ? intval($_POST["fromAge"]) : 0;
		$toAge = isset($_POST["toAge"]) ? intval($_POST["toAge"]) : 0;
		$id = isset($_POST["id"]) ? intval($_POST["id"]) : 0;

		$conn = mysqli_connect("localhost","root","root","job_seeker");
		
		if(isset($_FILES["photo"]) && $_FILES["photo"]["name"] != "")
		{
			$jobPhotoName = $_FILES["photo"]["name"];
			$jobPhotoLocation = "./Photo/Jobs/" . $jobPhotoName;

				$updateQuery = "update jobs set Position='$pos', Location='$local', township='$town', salary=$salary, job_requirements='$job_requirements', working_hours='$working_hours', photoLocation='$jobPhotoLocation', acceptance=null, minAge=$fromAge, maxAge=$toAge where Job_Id=$id";
				$conn->query($updateQuery);
				if ($conn->affected_rows > 0)
				{
					if(!file_exists('.'.$jobPhotoLocation))
					{
						move_uploaded_file($_FILES["photo"]["tmp_name"], '.'.$jobPhotoLocation);
					}
					
					header("Location: ../company_home.php");

				}				
			
		}
		else
		{
			$selectQuery = "select * from jobs where Job_Id=$id";
				
				$ResultSet  = $conn->query($selectQuery);
				while($rs = $ResultSet->fetch_assoc())
				{
					$jobPhotoLocation = $rs["photoLocation"];		
					
					$updateQuery = "update jobs set Position='$pos', Location='$local', township='$town', salary=$salary, job_requirements='$job_requirements', working_hours='$working_hours', photoLocation='$jobPhotoLocation', acceptance=null, minAge=$fromAge, maxAge=$toAge where Job_Id=$id";
					$conn->query($updateQuery);
					header("Location: ../company_home.php");					
				}
				
		}

?>
