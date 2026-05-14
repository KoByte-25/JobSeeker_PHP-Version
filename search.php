<?php
    session_start();
    $adminName = isset($_SESSION["AdminUserName"]) ? $_SESSION["AdminUserName"] : "";
    $cusUserName = isset($_SESSION["cusUserName"]) ? $_SESSION["cusUserName"] : "";

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Job Seeker</title>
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
            <a href="index.php" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
                <h1 class="m-0 text-primary"><img src="./Photo/Logo/JobSeeker.jpg" height="100px" width=""></h1>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="index.php" id="textConfig" class="nav-item nav-link active">ပင်မစာမျက်နှာ</a>
                    
                    <a href="aboutUs.php" id="textConfig" class="nav-item nav-link">ကျွန်ုပ်တို့အကြောင်း</a>
                    <a href="contact.php" id="textConfig" class="nav-item nav-link">ဆက်သွယ်ရန်</a>
                    <?php
                    	if($adminName == "")
                    	{
	                    	if($cusUserName=="")
	                    	{
	                    		?>
	                    			<div class="nav-item dropdown">
				                        <a href="#" id="textConfig" class="nav-link" data-bs-toggle="dropdown">အကောင့်ဝင်မည်</a>
				                        <div class="dropdown-menu rounded-0 m-0">
				                            <a href="customerLoginandRegister.php" id="textConfig" class="dropdown-item">အလုပ်ရှာသူ</a>
				                            <a href="comLoginandRegister.php" id="textConfig" class="dropdown-item">အလုပ်ရှင်များ </a>
				                        </div>
				                    </div>
	                    		<?php
	                    	}
	                    	else if($cusUserName!="")
	                    	{
	                    		?>
	                    			<a href="./php/logout.php" id="textConfig" class="nav-item nav-link">အကောင့်ထွက်မည်</a>
	                    		<?php
	                    	}
                    	}
                    	else
                    	{
                    		?>
                    			<a href="./php/logout.php" id="textConfig" class="nav-item nav-link">အကောင့်ထွက်မည်</a>
                    		<?php
                    	}
                    ?>
                </div>
                <?php
                	
                	if($cusUserName=="")
            		{
            		
                ?>
                <a href="profile.php" id="textConfig" class="btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block">ကိုယ်ရေးအချက်အလက်<i class="fa fa-arrow-right ms-3"></i></a>
            	<?php
            		}
                	else
                	{
            	?>
            	<a href="profile.php" id="textConfig" class="btn btn-primary rounded-0 py-4 px-lg-5 d-none d-lg-block"><?php echo $cusUserName; ?><i class="fa fa-arrow-right ms-3"></i></a>
            	<?php
                	}
                
            	?>
            </div>
        </nav>
        <!-- Navbar End -->

        <!-- Category Start -->
        <div class="container-xxl py-5">
            <div class="container">
            	<?php
            		$searchBy = isset($_POST["searchBy"]) ? $_POST["searchBy"] : "";
            		$keyword = isset($_POST["keyword"]) ? $_POST["keyword"] : "";
            		$conn = new mysqli("localhost", "root", "root", "job_seeker");

            		if($searchBy == "town")
            		{
            	?>
                <h1 class="text-center mb-5 wow fadeInUp" data-wow-delay="0.1s"><?php echo $keyword; ?> တွင်ရှိသောအလုပ်များ</h1>
                <div class="tab-class text-center wow fadeInUp" data-wow-delay="0.3s">
                    <div class="tab-content">
                    <?php
                    
          			  	$selectQuery = "SELECT * FROM jobs where township like '%$keyword%'";          			  						  
        			  	$ResultSet = $conn->query($selectQuery);

        			  	
            			if($ResultSet->num_rows > 0)
            			{
            			  $selectQuery1 = "SELECT * FROM jobs where township like '%$keyword%'";          			  						  
        			  	  $ResultSet1 = $conn->query($selectQuery1);
						 
            			  while($rs1 = $ResultSet1->fetch_assoc())
            			  {
        		    ?>
            					 <div id="tab-1" class="tab-pane fade show p-0 active"> <!--  ဆိုင်များ -->
		                            <div class="job-item p-4 mb-4">
		                                <div class="row g-4">
		                                <div class="col-sm-12 col-md-8 d-flex align-items-center">
		                                        <img class="flex-shrink-0 img-fluid border rounded" src="<?php echo $rs1['photoLocation']; ?>" alt="Image not Found" style="width: 80px; height: 80px;">
		                                        <div class="text-start ps-4">
		                                            <h5 class="mb-3"> <?php echo $rs1['Company_Name']; ?> </h5>
		                                            <span class="text-truncate me-3"><i class="fa fa-map-marker-alt text-primary me-2"></i> <?php echo $rs1['township']; ?> </span>
		                                            <span class="text-truncate me-3"><i class="fa fa-star text-primary me-3"></i> <?php echo $rs1['Position']; ?> </span>
		                                            <span class="text-truncate me-0"><i class="far fa-money-bill-alt text-primary me-2"></i> <?php echo $rs1['salary']; ?> </span>
		                                        </div>
		                                    </div>
		                                    <div class="col-sm-12 col-md-4 d-flex flex-column align-items-start align-items-md-end justify-content-center">
		                                        <div class="d-flex mb-3">
		                                        	<?php
		                                        		if($adminName=="")
		                                        		{
		                                        	?>
		                                        		<a class="btn btn-primary" href="Job Details.php?job_Id=<?php echo $rs1['Job_Id']; ?>">ကြည့်ရန်</a>
		                                            <?php
		                                        		}
		                                        		else
		                                        		{
		                                        	?>
		                                        		<!-- <a class="btn btn-primary" href="deleteJob?job_Id=<?php echo $rs1['Job_Id']; ?>">ဖျက်မည်</a> -->
		                                        		<a class="btn btn-primary" href="Job Details.php?job_Id=<?php echo $rs1['Job_Id']; ?>">ကြည့်ရန်</a>

                                                    <?php
		                                        		}
		                                        	?>
		                                        </div>
		                                    </div>
		                                </div>
		                            </div>
		                            
			                	</div>
            					 <?php
            					 
            			  		}
            			  }            			 
            			  else if($ResultSet->num_rows == 0)
            			  {
            				  ?>
            				  	<h1> <?php echo $keyword; ?>အတွက် တင်ထားသောလုပ်ငန်းများမရှိသေးပါ။ </h1>
            				  <?php
            			  }
            			  else{}
			             
            		}
            		else if($searchBy=="salary")
            		{
            			$sal = (int)$keyword;
                    	?>
                        <h1 class="text-center mb-5 wow fadeInUp" data-wow-delay="0.1s">နေ့စားခ/လစာ <?php echo $keyword; ?> နှင့်အထက်ရှိသော အလုပ်များ </h1>
                        <div class="tab-class text-center wow fadeInUp" data-wow-delay="0.3s">
                            <div class="tab-content">
                            <?php
                                                        
                    			  $selectQuery2 = "SELECT * FROM jobs where salary >= $sal order by salary";
                    			  
                    			  $ResultSet2  = $conn->query($selectQuery2);
                    			  if($ResultSet2->num_rows>0)
                    			  {
                    			  
                    			  while($rs2=$ResultSet2->fetch_assoc())                    			 
                    			  {
                		    ?>
                    					 <div id="tab-1" class="tab-pane fade show p-0 active"> <!--  ဆိုင်များ -->
        		                            <div class="job-item p-4 mb-4">
        		                                <div class="row g-4">
        		                                <div class="col-sm-12 col-md-8 d-flex align-items-center">
        		                                        <img class="flex-shrink-0 img-fluid border rounded" src="<?php echo $rs2["photoLocation"] ?>" alt="Image not Found" style="width: 80px; height: 80px;">
        		                                        <div class="text-start ps-4">
        		                                            <h5 class="mb-3"> <?php echo $rs2["Company_Name"] ?> </h5>
        		                                            <span class="text-truncate me-3"><i class="fa fa-map-marker-alt text-primary me-2"></i> <?php echo $rs2["township"] ?> </span>
        		                                            <span class="text-truncate me-3"><i class="fa fa-star text-primary me-3"></i> <?php echo $rs2["Position"] ?> </span>
        		                                            <span class="text-truncate me-0"><i class="far fa-money-bill-alt text-primary me-2"></i> <?php echo $rs2["salary"] ?> </span>
        		                                        </div>
        		                                    </div>
        		                                    <div class="col-sm-12 col-md-4 d-flex flex-column align-items-start align-items-md-end justify-content-center">
        		                                        <div class="d-flex mb-3">
        		                                        	<?php
        		                                        		if($adminName=="")
        		                                        		{
        		                                        	?>
        		                                        		<a class="btn btn-primary" href="Job Details.php?job_Id=<?php echo $rs2['Job_Id']; ?>">ကြည့်ရန်</a>
        		                                            <?php
        		                                        		}
        		                                        		else
        		                                        		{
        		                                        	?>
        		                                        		<!-- <a class="btn btn-primary" href="deleteJob?job_Id=<?php echo $rs2["job_Id"] ?>">ဖျက်မည်</a> -->
        		                                        	    <a class="btn btn-primary" href="Job Details.php?job_Id=<?php echo $rs2['Job_Id']; ?>">ကြည့်ရန်</a>

                                                            <?php
        		                                        		}
        		                                        	?>
        		                                        </div>
        		                                    </div>
        		                                </div>
        		                            </div>
        		                            
        			                	</div>
                    					 <?php
                    					 
                    			  		}
                    			  }
                    			  else
                    			  {
                    				  ?>
                    				  	<h1> မရှိသေးပါ။ </h1>
                    				  <?php
                    			  }
        			                
                    		}
            			?>
		        </div>
	        </div>
        </div>
        <!-- Category End -->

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