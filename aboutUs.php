<?php
    session_start();
    $uName = isset($_SESSION["cusUserName"]) ? $_SESSION["cusUserName"] : "";
    $cName = isset($_SESSION["CompanyUserName"]) ? $_SESSION["CompanyUserName"] : "";
    $adminName = isset($_SESSION["AdminUserName"]) ? $_SESSION["AdminUserName"] : "";
    $cusUserName = isset($_SESSION["cusUserName"]) ? $_SESSION["cusUserName"] : "";
    $comUserName = isset($_SESSION["CompanyUserName"]) ? $_SESSION["CompanyUserName"] : "";

?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
    <title>About Us</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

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

		<?php
			if($uName!="")
			{
		?>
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
                    <a href="index.php" id="textConfig" class="nav-item nav-link ">ပင်မစာမျက်နှာ</a>
                    
                    <a href="aboutUs.php" id="textConfig" class="nav-item nav-link active">ကျွန်ုပ်တို့အကြောင်း</a>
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
	                    	elseif($cusUserName!="")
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
        <?php
			}
            elseif($cName!="")
			//elseif($cName!="")
			{
		?>
			<!-- Navbar Start -->
        <nav class="navbar navbar-expand-lg bg-white navbar-light shadow sticky-top p-0" style="height: 150px">
            <a href="company_home.php" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
                <h1 class="m-0 text-primary"><img src="./Photo/Logo/JobSeeker.jpg" height="100px" width=""></h1>
            </a>
            <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto p-4 p-lg-0">
                    <a href="company_home.php" id="textConfig" class="nav-item nav-link">ပင်မစာမျက်နှာ</a>
                    
                    <a href="aboutUs.php" id="textConfig" class="nav-item nav-link active">ကျွန်ုပ်တို့အကြောင်း</a>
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
				
			}
			else
			{
		?>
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
                    <a href="index.php" id="textConfig" class="nav-item nav-link ">ပင်မစာမျက်နှာ</a>
                    
                    <a href="aboutUs.php" id="textConfig" class="nav-item nav-link active">ကျွန်ုပ်တို့အကြောင်း</a>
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
	                    	elseif($cusUserName!="")
	                    	{
	                    		?>
	                    			<a href="./php/Logout.php" id="textConfig" class="nav-item nav-link">အကောင့်ထွက်မည်</a>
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
		<?php
			}
        ?>

        <!-- Carousel Start -->
        <div class="container-fluid p-0">
            <div class="owl-carousel header-carousel position-relative">
                <div class="owl-carousel-item position-relative">
                    <img class="img-fluid" src="Photo/background/background1.jpg" alt="">
                    <div class="position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center" style="background: rgba(43, 57, 64, .5);">
                        <div class="container">
                            <div class="row justify-content-start">
                                <div class="col-10 col-lg-8">
                                    <h1 class="display-3 text-white animated slideInDown mb-4">Job Seeker အကြောင်း </h1>
                                 </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Carousel End -->


        <!-- About Start -->
        <div class="container-xxl py-5">
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.1s">
                        <div class="row g-0 about-bg rounded overflow-hidden">
                            <div class="col-6 text-start">
                                <img class="img-fluid w-100" src="./Photo/background/background1.jpg">
                            </div>
                            <div class="col-6 text-start">
                                <img class="img-fluid" src="" style="width: 85%; margin-top: 15%;">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid" src="" style="width: 85%;">
                            </div>
                            <div class="col-6 text-end">
                                <img class="img-fluid w-100" src="./Photo/background/background2.jpg">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 wow fadeIn" data-wow-delay="0.5s" style="width:550px">
                        <h2 class="mb-4">Job Seeker မှာ သင်နှင့်သင့်လျော်<br>သည့် အလုပ်ရှာဖွေလိုက်ပါ</h2>
                        <p class="mb-4">ယနေ့ခေတ်တွင် အင်တာနက်ကို အသုံးပြု၍ အလုပ်ရှာလိုသူတိုင်း အလုပ်ရှာကြသည်။ ဤပရောဂျက်သည် လစ်လပ်နေသောအလုပ်အား ဝဘ်ဆိုက်သို့ လျှောက်ထားရန်အတွက် အွန်လိုင်းရှာဖွေရေးပေါ်တယ်ကို တီထွင်ရန်ဖြစ်သည်။။</p>
						<h3>ရည်ရွယ်ချက်</h3>
                        <p><i class="fa fa-check text-primary me-3"></i> အလုပ်အကိုင်အခွင့်အလမ်းများ‌ပေါများခြင်း</p>
                        <p><i class="fa fa-check text-primary me-3"></i>အလုပ်ရှာဖွေရသည့် အချိန်၊ ငွေနှင့် လူအင်အားကို ချွေတာရန်</p>
                        <p><i class="fa fa-check text-primary me-3"></i>အလုပ်ရှာဖွေသူများ  မိမိနှင့်သင့်တော်သောအလုပ် အမြန်ရရှိစေခြင်း</p>
                        <p><i class="fa fa-check text-primary me-3"></i> အလုပ်ရှင်များမှလည်း လုပ်ငန်းနှင့်သင့်တော်သော လုပ်သားများ </p>
                        <p style="padding-left: 38px;">ရှာဖွေနိုင်ခြင်း</p>
                        
                    </div>
                </div>
            </div>
        </div>
        <!-- About End -->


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