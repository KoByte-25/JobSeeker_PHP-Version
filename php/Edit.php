<?php
		$name = isset($_POST["name"]) ? $_POST["name"] : "";
		//String dob = req.getParameter("dob");
		//String nrc = req.getParameter("nrc");
		$phNo = isset($_POST["phNo"]) ? $_POST["phNo"] : "";
		$email = isset($_POST["email"]) ? $_POST["email"] : "";
		$education = isset($_POST["education"]) ? $_POST["education"] : "";
		$computer = isset($_POST["computer"]) ? $_POST["computer"] : "";
		$salary = isset($_POST["salary"]) ? (int)$_POST["salary"] : 0;
		$prevJobs = isset($_POST["prevJobs"]) ? $_POST["prevJobs"] : "";
		$id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;
		
		
		$conn = mysqli_connect("localhost","root","root","job_seeker");

		if(isset($_FILES["profileImage"]) && $_FILES["profileImage"]["name"] != "")
		{
			$profilePhotoName = $_FILES["profileImage"]["name"];
			$profileLocation = "./Photo/profiles/" . $profilePhotoName;

			$updateQuery = "update customer set FullName='$name', phoneNo='$phNo', email='$email', education='$education', computer='$computer', salary=$salary, prevJobs='$prevJobs', profileLocation='$profileLocation', reported=null where Cus_Id=$id";

				$conn->query($updateQuery);
				if ($conn->affected_rows > 0)
				{
					if(!file_exists('.'.$profileLocation))
					{
						move_uploaded_file($_FILES["profileImage"]["tmp_name"], '.'.$profileLocation);
					}
					
					header("Location: ../profile.php");

				}		
				
		}
		else
		{
			$selectQuery = "select * from customer where cus_id='$id'";
				
				$result = $conn->query($selectQuery);
				while($rs = $result->fetch_assoc())
				{
					$profileLocation = $rs["profileLocation"];
					
					$updateQuery = "update customer set FullName='$name', phoneNo='$phNo', email='$email', education='$education', computer='$computer', salary=$salary, prevJobs='$prevJobs', profileLocation='$profileLocation', reported=null where Cus_Id=$id";
										
					$conn->query($updateQuery);
										
					header("Location: ../profile.php");

	
				}
						
		}

?>
