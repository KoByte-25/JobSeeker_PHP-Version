<?php
		$name = isset($_POST['name']) ? $_POST['name'] : '';
		$pwd = isset($_POST['pwd']) ? $_POST['pwd'] : '';
		
		if($name === "Admin" && $pwd === "admin")
		{
			session_start();
			$_SESSION['AdminUserName'] = $name;
			header("Location: ../companies.php");
			exit();
		}
		
		else
		{
				$conn = new mysqli("localhost", "root", "root", "job_seeker");
				
				$selectQuery = "SELECT * FROM company_account WHERE Com_User_Name = '$name' AND Com_Password = '$pwd'";
				
				$ResultSet = $conn->query($selectQuery);
				if($rs = $ResultSet->fetch_assoc())
				{
					session_start();
					$_SESSION['CompanyUserName'] = $name;
					header("Location: ../company_home.php");
					exit();
				}
				
				else
				{
					header("Location: ../comLoginandRegister.php?loginErrMsg=အသုံးပြုသူအမည် သို့မဟုတ် လျှို့ဝှက်နံပါတ်မှားယွင်းနေပါသည်");
				}
			
		}

?>
