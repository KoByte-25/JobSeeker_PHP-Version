
<?php
		//getting form data
		$name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
		$password = isset($_POST["password"]) ? $_POST["password"] : "";
		$fullname = isset($_POST["fullname"]) ? $_POST["fullname"] : "";
		$dob = isset($_POST["dob"]) ? $_POST["dob"] : "";
		$nrc = isset($_POST["NRC"]) ? $_POST["NRC"] : "";
		$phone = isset($_POST["phone"]) ? $_POST["phone"] : "";
		$email = isset($_POST["email"]) ? $_POST["email"] : "";
		$education = isset($_POST["education"]) ? $_POST["education"] : "";
		$computer = isset($_POST["computer"]) ? $_POST["computer"] : "";
		$salary = isset($_POST["salary"]) ? (int)$_POST["salary"] : 0;
		$prevJobs = isset($_POST["prevJobs"]) ? $_POST["prevJobs"] : "";

		$profilePhotoName = $_FILES["profileImage"]["name"];
		$profileLocation = "./Photo/profiles/" . $profilePhotoName;
			
			$conn = new mysqli("localhost", "root", "root", "job_seeker");
			
			$selectQuery="select * from customer where cusUserName='$name'";
			
			$result = $conn->query($selectQuery);
			if ($result->num_rows > 0)
			{
				header("Location: ../customerLoginandRegister.php?registerErrMsg=အသုံးပြုသူအမည်သည် ရှိနေပြီးသားဖြစ်ပါသည်");
			}
			
			else
			{
				$insertQuery = "insert into customer(cusUserName, cusPassword, FullName, dob, NRC, phoneNo, email, education, computer, salary, prevJobs, profileLocation) values ('$name', '$password', '$fullname', '$dob', '$nrc', '$phone', '$email', '$education', '$computer', '$salary', '$prevJobs', '$profileLocation')";
				$conn->query($insertQuery);
				if ($conn->affected_rows > 0)
				{
					if(!file_exists('.'.$profileLocation))
					{
						move_uploaded_file($_FILES["profileImage"]["tmp_name"], '.'.$profileLocation);
					}

					session_start();
					$_SESSION["cusUserName"] = $name;
					header("Location: ../index.php");

				}
			}
		

?>
