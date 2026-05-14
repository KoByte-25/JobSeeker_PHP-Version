<?php
		$username = isset($_POST['username']) ? trim($_POST['username']) : '';
		$pwd = isset($_POST['pwd']) ? $_POST['pwd'] : '';
		$phNo = isset($_POST['phNo']) ? $_POST['phNo'] : '';
		$email = isset($_POST['email']) ? $_POST['email'] : '';

		
			$conn = new mysqli("localhost", "root", "root", "job_seeker");
			
			$selectQuery="select * from company_account where Com_User_Name='$username'";
			$ResultSet  = $conn->query($selectQuery);
			if($rs = $ResultSet->fetch_assoc())
			{
				header("Location: ../comLoginandRegister.php?registerErrMsg=အသုံးပြုသူအမည်သည် ရှိနေပြီးသားဖြစ်ပါသည်");
			}
			
			else
			{
				$insertQuery = "insert into company_account(Com_User_Name, Com_Password, phNo, email) values ('$username', '$pwd', '$phNo', '$email')";
				$conn->query($insertQuery);
				
				session_start();
				$_SESSION['CompanyUserName'] = $username;
				header("Location: ../company_home.php");
			}

?>
