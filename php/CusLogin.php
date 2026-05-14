<?php

		$name = isset($_POST["name"]) ? $_POST["name"] : "";
		$pwd = isset($_POST["pwd"]) ? $_POST["pwd"] : "";
		
		if($name === "Admin" && $pwd === "admin")
		{
			session_start();
			$_SESSION["AdminUserName"] = $name;
			header("Location: ../users.php");
		}
		
		else
		{
				session_start();
				$conn = new mysqli("localhost", "root", "root", "job_seeker");
			
				$selectQuery="select * from customer where cusUserName='$name' and cusPassword='$pwd'";
				$result = $conn->query($selectQuery);
				
				if($result->num_rows > 0)
				{
					$_SESSION["cusUserName"] = $name;
					header("Location: ../index.php");
				}
				
				else
				{
					header("Location: ../customerLoginandRegister.php?loginErrMsg=အသုံးပြုသူအမည် သို့မဟုတ် လျှို့ဝှက်နံပါတ်မှားယွင်းနေပါသည်");
				}
				
			
		}

?>
