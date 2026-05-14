<?php
    session_start();
    $comUserName = isset($_SESSION["CompanyUserName"]) ? $_SESSION["CompanyUserName"] : "";
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Post a Job</title>
<meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
    <style>
    	#textConfig
    	{
    		font-size: 17px;
    	}
    	
    	.card {
            background: #00b474;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 700px;
            margin: 10% 25%;
        }

        .form-table {
            width: 100%;
            margin: 0 10px;
        }

        .form-table .form-header
        {
            text-align: center;
            padding: 2% 0 3% 0;
            font-weight: bold;
            font-size: 20px;
            background: transparent;
            border: none;
        }

        .form-table th,
        .form-table td {
            padding: 10px;
            text-align: left;
        }

        .form-table td input {
            width: 100px;
            padding: 5px;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        
        .form-table .input-field1
        {
		width:13%;
		height: 30px;
		background:#f0f0f0;
		border:1px solid #85bbbd;
		border-radius: 10px;
		display: flex;
		align-items: center;
	    cursor: pointer;
	    margin: 0 10px;
		}
        
        .form-table td textarea, select
        {
        	height: 100px;        	
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }

        .form-table td:last-child input {
            width: 100%;
        }

		
        .form-table td label {
            font-weight: bold;
            color: black;
			font-size: 18px;
        }

        .tdRight
        {
        	width: 10%;
        }

        .form-table td input[type="submit"] {
            background: linear-gradient(-45deg, #fff, #00b474);
            color: black;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            padding: 10px 20px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
        }
    	 
    </style>
</head>
<body>
<div class="container-xxl bg-white p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0" style="height: 150px">
            <a href="company home.php" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
                <h1 class="m-0 text-primary"><img src="./Photo/Logo/JobSeeker.jpg" height="100px" width=""></h1>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="company_home.php" id="textConfig" class="nav-item nav-link active">ပင်မစာမျက်နှာ</a>
                    
                    <a href="aboutUs.php" id="textConfig" class="nav-item nav-link">ကျွန်ုပ်တို့အကြောင်း</a>
                    <a href="contact.php" id="textConfig" class="nav-item nav-link">ဆက်သွယ်ရန်</a>
                    
                    <?php 
                    	if($comUserName=="")
                    	{
                    		?>
                    			<a href="comLoginandRegister.php" id="textConfig" class="dropdown-item">အကောင့်ဝင်မည် </a>
                    		<?php
                    	}
                    	else
                    	{
                    		?>
                    			<a href="./php/logout.php" id="textConfig" class="nav-item nav-link">အကောင့်ထွက်မည်</a>
                    		<?php
                    	}
                    ?>
                </div>
                <a href="postAjob.php" id="textConfig" class="btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block">အလုပ်သစ်တင်ရန်<i class="fa fa-arrow-right ms-3"></i></a>
            </div>
        </nav>
        <!-- Navbar End -->
        
<?php
$job_Id = isset($_GET["job_Id"]) ? intval($_GET["job_Id"]) : 0;

	$conn = new mysqli("localhost", "root", "root", "job_seeker");
	
	$selectQuery = "select * from jobs where Job_Id=$job_Id";
	
	$ResultSet  = $conn->query($selectQuery);
	while($rs = $ResultSet->fetch_assoc())
	{
?>
<form method="post" enctype="multipart/form-data" action="./php/job_Edit.php">
<div class="card">
<div class="div1" align="center">
	<h1 class="h1"> အချက်အလက်များ ပြင်ဆင်ပါ </h1>
</div>
<table class="form-table">
	<tr>
		<td> <label> အလုပ်နေရာအမျိုးအစား </label> </td>
		<td class="tdRight"> <input type="text" name="pos" value="<?php echo $rs["Position"]; ?>"/> </td>
	</tr>
	<tr>
		<td><label> ဆိုင်လိပ်စာ အပြည့်အစုံ </label>	</td>
		<td class="tdRight"> <textarea name="local" rows="5" cols="50"> <?php echo $rs["Location"]; ?> </textarea> </td>
	</tr>
	<tr>
		<td><label> မြို့နယ် </label> </td>
		<td class="tdRight"> <input type="text" name="town" value="<?php echo $rs["township"]; ?>"/> </td>
	</tr>
	<tr>
		<td> <label> ခန့်မှန်းလစာ </label>  </td>
		<td class="tdRight"> <input type="text" name="salary" value="<?php echo $rs["salary"]; ?>"/> </td>
	</tr>
	<tr>
		<td> <label> လုပ်ငန်းလိုအပ်ချက်များ </label> </td>
		<td class="tdRight"> 
			<p style="display: flex; margin-left: 20%;">
				<label> အသက် </label> 
				 <select name="fromAge" class="input-field1">
				 	<?php for($i=10; $i<=60; $i++)
				 		{
				 			if($i==$rs["minAge"])
				 			{
				 	?>>
				 				<option value="<?php echo $i; ?>" selected><?php echo $i; ?></option>
				 	<?php 
				 			}
				 			else
				 			{
				 	?>
				 				<option value="<?php echo $i; ?>"><?php echo $i; ?></option>
				 	
				 	<?php
				 			}
				 		}
				 	?>
				 </select>
				 <label> မှ </label> 
				 <select name="toAge" class="input-field1">
				 	<?php for($i=18; $i<=60; $i++)
				 		{
					 		if($i==$rs["maxAge"])
				 			{
				 	?>
				 				<option value="<?php echo $i; ?>" selected><?php echo $i; ?></option>
				 	<?php 
				 			}
					 		else
					 		{
					 ?>
				 				<option value="<?php echo $i; ?>"><?php echo $i; ?></option>				 	
				 	<?php
					 		}
				 		}
				 	?>
				 </select>
				 <label> အတွင်း </label> 
			</p>
			<textarea name="jobRequirements" rows="5" cols="50"> <?php echo $rs["job_requirements"]; ?> </textarea> 
		</td>
	</tr>
	<tr>
		<td> <label> အလုပ်လုပ်ချိန် </label> </td> 
		<td class="tdRight"> <input type="text" name="workingHours" value="<?php echo $rs["working_hours"]; ?>"/> </td>
	</tr>
	<tr>
		<td> <label>အလုပ်ဓာတ်ပုံ</label> </td> 
		<td class="tdRight"> <input type="file" name="photo"/> </td> 
	</tr>
	<tr>
		<td colspan="2">
			<input type="hidden" name="id" value="<?php echo $rs["Job_Id"]; ?>" />
			<input type="submit" value="ပြင်မည်"/>
		</td>
	</tr>
</table>
</div>
</form>
<?php
}
?>

<!-- Footer Start -->
        <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">
                    <div class="col-lg-6 col-md-6">
                        <h5 class="text-white mb-4">ကုမ္ပဏီနှင့်သက်ဆိုင်သော</h5>
                        <a class="btn btn-link text-white-50" href="aboutUs.php">ကျွန်ုပ်တို့အကြောင်း</a>
                        <a class="btn btn-link text-white-50" href="contact.php">ဆက်သွယ်ရန်</a>
                        <a class="btn btn-link text-white-50" href="userguide.php">ဝက်ဆိုဒ်လမ်းညွှန်</a>
                    </div>
                    <div class="col-lg-6 col-md-6">
                        <h5 class="text-white mb-4">ကုမ္ပဏီလိပ်စာ</h5>
                        <p class="mb-2"><i class="fa fa-map-marker-alt me-3"></i>ပုသိမ်-ငွေဆောင်လမ်း၊ ကြိုးတံတားဟောင်းအနီး။ ပုသိမ်မြို့။</p>
                        <p class="mb-2"><i class="fa fa-phone-alt me-3"></i>+95 9782134072</p>
                        <p class="mb-2"><i class="fa fa-envelope me-3"></i>jobseeker2372001@gmail.com</p>
                        <div class="d-flex pt-2">
                            <a class="btn btn-outline-light btn-social" href="https://www.facebook.com/profile.php?id=61557162775793"><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-outline-light btn-social" href="https://www.youtube.com/channel/UChKoKVhG58MqZ617CofgiYQ"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                 </div>
            </div>
            <div  class="container">
                <div class="copyright">
                    <div class="row">
                        <div class="col-md-5 text-center text-md-start mb-3 mb-md-0" style="margin:auto;">
                            &copy; <a class="border-bottom" href="#">Job Seeker</a>, All Right Reserved. 
							
							<!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
							Developed By <a class="border-bottom" href="https://www.facebook.com/profile.php?id=61554436422734">Risk The Code - RTC</a>
							Template Designed By <a class="border-bottom" href="https://htmlcodex.com">HTML Codex</a>
                        </div>
                        </div>
                    </div>
                </div>
             </div>
        <!-- Footer End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/wow/wow.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>
</html>