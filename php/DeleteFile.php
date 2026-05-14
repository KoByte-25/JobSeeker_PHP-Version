<?php
		$filename= isset($_GET['filename']) ? $_GET['filename'] : '';
		$id = isset($_GET['id']) ? $_GET['id'] : '';

			$conn = mysqli_connect("localhost","root","root","job_seeker");
			
			$deleteQuery = "delete from userdocumentation where filename='$filename'";
			$conn->query($deleteQuery);
			$fullfilename = "./userDocumentation/".$filename;
			unlink('.'.$fullfilename);
			
			header("Location: ../userEdit.php?id=$id");

?>
