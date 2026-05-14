<?php
	$cusUserName = isset($_POST['cusUserName']) ? $_POST['cusUserName'] : "";
	
	if(isset($_FILES["file"]) && $_FILES["file"]["name"] != "")
	{
		$fileName = $_FILES["file"]["name"];
		$fullFileName = date("Y-m-d_H-i-s") . "_" . $cusUserName . "_" . $fileName;
		$fileLocation = "./userDocumentation/" . $fullFileName;

		$conn = mysqli_connect("localhost","root","root","job_seeker");
		$insertQuery = "insert into userDocumentation (cusUserName, filename, fileLocation) values ('$cusUserName', '$fullFileName', '$fileLocation')";
		$conn->query($insertQuery);
		if ($conn->affected_rows > 0)
		{
			if(!file_exists('.'.$fileLocation))
			{
				move_uploaded_file($_FILES["file"]["tmp_name"], '.'.$fileLocation);
			}
			
			header("Location: ../userEdit.php");
		}
	}
	else
	{
		header("Location: ../userEdit.php");	
	}
?>