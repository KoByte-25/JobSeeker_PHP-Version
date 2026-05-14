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
    	
    	.nextA
        {
        	width: 80px;
        	border-radius: 50px;
        	box-shadow: 5px 5px 10px #000;
        	background: #00b474;
        	color: white;
			padding: 10px;
			margin-right: 20px;
        	float: right;
        	text-align: center;
        }
    </style>
</head>
<body>
	<div class="container-xxl bg-white p-0" style="width: 10000px">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0" style="height: 150px">
            <a href="users.php" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
                <h1 class="m-0 text-primary"><img src="./Photo/Logo/JobSeeker.jpg" height="100px" width=""></h1>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="users.php" id="textConfig" class="nav-item nav-link">users</a>
                    <a href="companies.php" id="textConfig" class="nav-item nav-link">companies</a>
                    <a href="requestedjobs.php" id="textConfig" class="nav-item nav-link active">Requested Jobs 
                    	<?php
                    	
                        
                        
                        $selectQuery1 = "select * from jobs where acceptance is null";
                                            
                        $conn = new mysqli("localhost", "root", "root", "job_seeker");
                			
                			$ResultSet1 = $conn->query($selectQuery1);               			  	
                        	
                        if($ResultSet1->num_rows > 0)
                        {
                    	?>
                    		<sup> <?php echo $ResultSet1->num_rows; ?></sup>
                    	<?php
                        }
                    	?>
                    	
                    </a>
                    <a href="./php/logout.php" id="textConfig" class="nav-item nav-link">Logout</a>
                </div>
            </div>
        </nav>
        <!-- Navbar End -->
        
        <?php
        if($ResultSet1->num_rows>0)
        {
        ?>
        	<div style="text-align: center; padding: 2%;"> <h1 style="color: #00b474;"> Requested Jobs </h1></div>
        <?php        	
    			while($rs1 = $ResultSet1->fetch_assoc())
    			{
    	?>
    		<!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                        <div class="row g-0 about-bg rounded overflow-hidden">
                        	<img class="img-fluid" src="<?php echo $rs1['photoLocation']; ?>" style="width: 100%; height: 500px;">
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s">
                    	<h1 class="mb-4"><?php echo $rs1['Company_Name']; ?></h1>
                        <p><i class="fa fa-star text-primary me-3"></i> <?php echo $rs1['Position']; ?></p>
                        <p><i class="fa fa-map-marker-alt text-primary me-3"></i> <?php echo $rs1['Location']; ?> ၊ <?php echo $rs1['township']; ?></p>
                        <p><i class="far fa-money-bill-alt text-primary me-3"></i>
                        <?php 
                        	if($rs1["monthlyOrdaily"] == "နေ့စား")
                        	{
                        		?>
                        			နေ့စား လုပ်အားခ - <?php echo $rs1["salary"]; ?> ကျပ်
                        		<?php
                        	}
                        	
                        	else
                        	{
                        		?>
                    			အခြေခံ လစာ - <?php echo $rs1["salary"]; ?> ကျပ်
                    		<?php
                        	}
                        ?>
                        </p>
                        <p><i class="text-primary me-3"><img src="./Photo/icon/age-group.jpg" width="20px" height="20px"></i> အသက် <?php echo $rs1["minAge"]; ?> မှ <?php echo $rs1["maxAge"]; ?> အတွင်း</p>
                        <p><i class="fa fa-check text-primary me-3"></i> <?php echo $rs1["job_requirements"]; ?></p>
                        <p><i class="fa fa-clock text-primary me-3"></i><?php echo $rs1["working_hours"]; ?></p>
                        <a class="nextA" href="./php/acceptance.php?job_id=<?php echo $rs1["Job_Id"]; ?>&flag=accepted"> Accept </a>
                        <a class="nextA" href="./php/acceptance.php?job_id=<?php echo $rs1["Job_Id"]; ?>&flag=rejected"> Reject </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->
    	<?php
    			}       	
                
        }
        else
        {
        ?>
        	<div style="text-align: center; padding: 2%;"> <h1 style="color: #00b474;"> There is no requested Jobs </h1></div>
        <?php
        }
        ?>
	
	<!-- Footer Start -->
        <div class="container-fluid bg-dark text-white-50 footer pt-5 mt-5 wow fadeIn" data-wow-delay="0.1s">
            <div class="container py-5">
                <div class="row g-5">
                    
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