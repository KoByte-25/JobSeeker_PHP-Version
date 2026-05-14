<?php
	session_start();
	if(isset($_SESSION["AdminUserName"]))
	{
		unset($_SESSION["AdminUserName"]);
	}
	else if(isset($_SESSION["cusUserName"]))
	{
		unset($_SESSION["cusUserName"]);
	}
	else if(isset($_SESSION["CompanyUserName"]))
	{
		unset($_SESSION["CompanyUserName"]);
	}
	header("Location: ../index.php");
?>
