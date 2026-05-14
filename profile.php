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
    .pdflink{
    color:black;
  }
  input[type=submit]{ background: green;color:white;
  }
  .pdflink:hover{
  color:green;}
    	#textConfig
    	{
    		font-size: 17px;
    	}
    	
    	.profile-container {
            max-width: 600px;
            height: auto;
            margin: 20px auto;
            background: #8deac9;
            padding: 20px;
            border: none;
            border-radius: 8px;
            box-shadow: 5px 5px 20px #00b074;
        }
        .profile-picture {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 20px;
            display: block;
            border: 5px solid #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .profile-name {
            text-align: center;
            font-size: 24px;
            margin-bottom: 10px;
        }
        .profile-info {
            padding: 0 20px;
            font-weight: bold;
            color: #000;
        }
        .profile-info .table1 tr {
            margin: 10px 0;
            height: 35px;
        }
        
        .profile-info .table1 tr td
        {
        	padding: 0 10px;
        }
        
        .profile-info .profilelink
        {
        	border-radius: 50px;
        	box-shadow: 5px 5px 10px #000;
        	background: #fff;
        	color: black;
        	padding: 10px;
        	float: right;
        }
        
        
    	.table2
    	{
    		margin-left: 5%;
    		width: 90%;
    	}
    	
    	.table2 tr .topleft
    	{
    		border-top-left-radius: 10px;
    	}
    	
    	.table2 tr .topright
    	{
    		border-top-right-radius: 10px;
    	}
    	
    	.table2 tr th
    	{
    		max-width: 100px;
    		text-align: center;
    		background-color: #8deac9;
    		font-weight: bold;
    	}
    	
    	.table2 tr td
    	{
    		text-align: center;
    		border-bottom: 3px solid #8deac9;
    	}
    	
    	.table2 tr th, .table2 tr td
    	{
    		height: 50px;
    		font-size: 20px;
    		padding: 10px 30px;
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
        if($cusUserName=="")
		{
        ?>
		<!-- Testimonial Start -->
        <div class="container-xxl py-5 wow fadeInUp" data-wow-delay="0.1s">
            <div class="container">
                    <div class="testimonial-item bg-light rounded p-4">
                        <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
                        <i class="fa fa-quote-right fa-2x text-primary mb-3" style="float: right;"></i>
                        <p style="text-align: center;"> ပရိုဖိုင်း ကြည့်ရန် အကောင့်အရင်ဝင်ထားဖို့လိုအပ်သည်။ </p>
                  	</div>
            </div>
        </div>
        <!-- Testimonial End -->
        <?php
		}
        else
        {
        ?>
        	<?php
        	
				$conn = mysqli_connect("localhost","root","root","job_seeker");
    			
    			$selectQuery = "select * from customer where cusUserName='$cusUserName'";
    			   			
    			$result = $conn->query($selectQuery);
    			while($rs = $result->fetch_assoc())
    			{
        	?>
	        	<div class="profile-container">
			        <img class="profile-picture" src="<?php echo $rs['profileLocation']; ?>" alt="Profile Picture">
			        
<?php
                    if($rs['reported'] == 1)
                    {
                    ?>
                    <h2 class="profile-name" style="color: red;"><?php echo $rs['FullName']; ?></h2>
						<span style="color: red;">သင်၏ ကိုယ်ရေးအချက်အလက်များ မှားယွင်းနေသည်ဟု တိုင်ကြားခံထားရပါသည်။ ကျေးဇူးပြု၍ မှန်ကန်သော ကိုယ်ရေး အချက်အလက်များ ထည့်သွင်းပေးပါ။</span>

			        <?php
                    }
                    else
                    {
                    ?>
                    <h2 class="profile-name"><?php echo $rs['FullName']; ?></h2>
                    <?php
                    }
                    ?>			        

					<div class="profile-info">
			           <table class="table1">
			        		<tr>
			        			<td> မွေးသက္ကရာဇ်: </td>
			        			<td> <?php echo $rs['dob']; ?> </td>
			        		</tr>
			        		<tr>
			        			<td> မှတ်ပုံတင်အမှတ်: </td>
			        			<td> <?php echo $rs['NRC']; ?> </td>
			        		</tr>
			        		<tr>
			        			<td> ဖုန်းနံပါတ်: </td>
			        			<td> <?php echo $rs['phoneNo']; ?> </td>
			        		</tr>
			        		<tr>
			        			<td> အီးမေးလ်: </td>
			        			<td> <?php echo $rs['email']; ?> </td>
			        		</tr>
			        		<tr>
			        			<td> ပညာအရည်အချင်း: </td>
			        			<td> <?php echo $rs['education']; ?> </td>
			        		</tr>
			        		<tr>
			        			<td> ကွန်ပျူတာတက်ကျွမ်းမှုအဆင့်: </td>
			        			<td> <?php echo $rs['computer']; ?> </td>
			        		</tr>
			        		<tr>
			        			<td> မျှော်မှန်းလစာ: </td>
			        			<td> <?php echo $rs['salary']; ?></td>
			        		</tr>
			        		<tr>
			        			<td> အရင်တုန်းက လုပ်ဖူးသောအလုပ်များ: </td>
			        			<td> <?php echo $rs['prevJobs']; ?></td>
			        		</tr>
			        		
		        		
		    <?php
			   	
    			$selectQuery1 = "select filename, fileLocation from userDocumentation where cusUserName='$cusUserName'";
    			
    			$result1 = $conn->query($selectQuery1);
    			    			
    			if ($result1->num_rows == 0)
    			{
    				echo "<tr><td></td></tr><tr><td colspan=2 style='color: blue;'>အခြားစာရွက်စာတမ်းများအား ထပ်မံပူးတွဲတင်ပြထားခြင်းမရှိပါ။</td></tr>";
    			}
    			else
    			{
    				echo "<tr><td></td></tr><tr><td colspan=2>ထပ်မံပူးတွဲတင်ပြထားသော အခြားစာရွက်စာတမ်းများ <br> <span style='color: red'>စာရွက်စာတမ်းများ ထပ် မနေအောင် ဂရုပြုပါ။</span> </td></tr>"; 
    				
        			$result3 = $conn->query($selectQuery1);
        			echo "<td colspan=2><table id=table2>";
					$no=1;
        			while($rs3 = $result3->fetch_assoc())
        			{		
          			          
             ?>
   <tr>    <td> <?php echo $no . '.'; $no++; ?></td><td>  <a class="pdflink"  href="./php/download.php?fileName=<?php echo $rs3['filename'] ?>&fileLocation=<?php echo $rs3['fileLocation']; ?>"><?php echo $rs3['filename']; ?></a></td></tr>
           <?php

        			}
    				
    			}
    			
	        
            echo "</table></td></tr>";
            ?>
		        		
		        		</table>
			        	<a class="profilelink" href="userEdit.php?id=<?php echo $rs['Cus_Id']; ?>"> အချက်အလက်များ ပြင်မည် </a>
			        	<br>
			        	
			      </div>
	    	</div>
        	<br>
        	<?php
	        }
	        
        	?>
        		
        	<?php
        	          
            
    			$cusId = 0;
    			$selectQuery4 = "select * from customer where cusUserName='$cusUserName'";
    			    			
    			$ResultSet4 = $conn->query($selectQuery4);
    			
    			while($rs4 = $ResultSet4->fetch_assoc())
    			{
    				$cusId = $rs4['Cus_Id'];
    			}
    			
    			$selectQuery5 = "select jobs.company_name, jobs.position, apply.Apply_Id, jobs.job_id from apply, jobs where apply.job_id=jobs.job_id and cus_id='$cusId'";
    			    			
    			$result5 = $conn->query($selectQuery5);    			 			
    			
    			if($result5->num_rows > 0)
    			{
    		?>
    			<br>
        		<table class="table2">
        			<tr>
        				<th colspan="2" class="topleft"> <?php echo $cusUserName; ?> လျှောက်ထားသောအလုပ်များ </th>
        				<th colspan="2" class="topright"></th>
        			</tr>
        		 	<tr>
        		 		<th> ဆိုင်နာမည် (သို့) ကုမ္ပဏီနာမည် </th>
        		 		<th> အလုပ်နေရာ </th>
        		 		<th style="width: 20%"></th>
        		 		<th style="width: 30%"></th>
        		 	</tr>
    		<?php		    							
	    			while($rs5 = $result5->fetch_assoc())
	    			{
        	?>
	        		<tr>
	        		 	<td> <?php echo $rs5['company_name']; ?> </td>
	        		 	<td> <?php echo $rs5['position']; ?> </td>
	       	<?php
	       				$jobid = $rs5['job_id'];
				       	$selectQuery6 = "select jobs.company_name, jobs.position from jobs, interview where jobs.job_id=interview.job_id and cus_id='$cusId' and jobs.job_id=$jobid";
						$result6 = $conn->query($selectQuery6);
						
						if($result6->num_rows > 0)
						{
							$selectQuery7 = "select jobs.company_name, jobs.position, company_account.phNo, interview.date as idate, interview.time as itime, place, type, others from jobs, interview, company_account where jobs.job_id=interview.job_id and jobs.com_acc_id=company_account.com_acc_id and cus_id='$cusId' and jobs.job_id=$jobid";
							$result7 = $conn->query($selectQuery7);
							$formattedDate = null;
							$formattedTime = null;
							while($rs7 = $result7->fetch_assoc())
							{
								$dString = $rs7['idate'];
								$originalDate = new DateTime($dString);
								$formattedDate = $originalDate->format('d M, Y');
								
								$interviewTime = $rs7['itime'];
						    	$time = new DateTime($interviewTime);
								$formattedTime = $time->format('h : i A'); 
								
	       	?>
	       				
	       				<td colspan=2 style="font-size: 20px; font-weight: bold;color: #00b074;">အင်တာဗျူးခေါ်ထားပါသည်။
	       				<p style="font-size: 15px;"> <label> နေ့ရက်: &nbsp; </label><?php echo $formattedDate; ?> </p>
	       				<p style="font-size: 15px;"> <label> အချိန်: &nbsp; </label><?php echo $formattedTime; ?> </p>
	       			<?php
	       				if($rs7['place'] == null)
	       				{
	       			?>
	       				<p style="font-size: 15px;"> <label> <?php echo $rs7['type']; ?>'s Link: </label> <br><?php echo $rs7['others']; ?> </p>
	       			<?php
	       				}
	       				else
	       				{
	       			?>
	       				<p style="font-size: 15px;"> <label> နေရာ &nbsp; </label><?php echo $rs7['place']; ?> </p>
	       				
	       			<?php
	       				}
	       			?>
	       				<p style="font-size: 15px;"> ထပ်မံသိရှိလိုသည်များကို လုပ်ငန်းရှင်၏ ဖုန်းနံပါတ် <?php echo $rs7['phNo']; ?> ကိုခေါ်ဆို၍ ဆက်သွယ်မေးမြန်းနိုင်ပါသည်။ </p>
	       				</td>
	       	<?php
							}
	    				}
						else
	    				{
	       	?>
	       				<td> <a href="./php/deleteapply.php?applyId=<?php echo $rs5['Apply_Id']; ?>"> ဖျက်ရန်</a></td>	       				
	       				<td> အင်တာဗျူးမခေါ်ထားသေးပါ။ </td>
	        		
        	<?php
    					}
    		
    				}
	    	?>
    			</tr>
    			</table>
    		<?php
    			}
    			else
    			{
    		?>
    			<p style="font-size: 20px; font-weight: bold; text-align: center; margin-top: 10px; color: #00b074;"> သင်လျှောက်ထားသော အလုပ်များမရှိသေးပါ။ အခုပဲ အလုပ်လျှောက်လိုက်ပါ။ </p>
    		<?php
    			}
	        
        	?>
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