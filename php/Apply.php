<?php
	require '../PHPMailer/src/PHPMailer.php';
	require '../PHPMailer/src/SMTP.php';
	require '../PHPMailer/src/Exception.php';

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

		$minAge=0;
		$maxAge=0;
		$cusId = 0;
		$email = "";
		$name = "";
		$position = "";
		$fullname = "";
		$dob = "";
		$nrc = "";
		$phno = "";
		$cus_email = "";
		$username = "";
		$subject = "သင်တင်ထားသော လုပ်ငန်းနေရာအတွက် အလုပ်လျှောက်ထားသူရှိကြောင်း အသိပေးခြင်း";
		$body = "";
		
		$hostName = "smtp.gmail.com";
		$smtpAuthFlag = true;
		$emailUserName = "jobseeker.noreply@gmail.com";
		$pwd = "vwoh anhs mfcb cnxv";
		$smtpSecureType = "tls";
		$portNo = 587;

		session_start();
		$cusUserName = isset($_SESSION["cusUserName"]) ? $_SESSION["cusUserName"] : "";

		$conn = new mysqli("localhost", "root", "root", "job_seeker");

		$mail = new PHPMailer(true);


		if($cusUserName!="")
		{
			$job_Id = isset($_POST["job_Id"]) ? $_POST["job_Id"] : 0;
			$exp = isset($_POST["experience"]) ? $_POST["experience"] : "";
			if($exp=="")
			{
				$exp = "မရှိပါ";
			}
			
			$age=0;
			
			
				$selectQuery = "select * from customer where cusUserName='$cusUserName'";
								
				$ResultSet  = $conn->query($selectQuery);
				if($rs = $ResultSet->fetch_assoc())
				{
					$cusId=$rs["Cus_Id"];
					
					//for age calculation
					$date = $rs['dob']; // e.g. 2000-05-15

					$birthdate = new DateTime($date);
					$today = new DateTime();

					$diff = $today->diff($birthdate);
					$age = $diff->y;
					
				}
				else
				{
					$cusId=0;
				}
				
				
				
				$selectQuery1 = "select * from jobs where job_id=$job_Id";
				
				$ResultSet1 = $conn->query($selectQuery1);
				
				if($rs1 = $ResultSet1->fetch_assoc())
				{
					$minAge = $rs1["minAge"];
					$maxAge = $rs1["maxAge"];
				}
				
				else
				{
					$minAge =0;
					$maxAge =0;
				}
				
				
				if($age>=$minAge && $age<=$maxAge)
				{
					$insertQuery = "insert into apply(Cus_Id, Job_Id, experience) values ($cusId, $job_Id, '$exp')";
					$conn->query($insertQuery);
					
					$emailSelect = "select company_account.email as email, jobs.company_name as name, jobs.position as position, company_account.com_user_name as username from company_account, jobs where company_account.com_acc_id=jobs.com_acc_id and jobs.job_id="  . $job_Id;
					$emailRS = $conn->query($emailSelect);
					if($ers = $emailRS->fetch_assoc()) 
					{
						$email = $ers["email"];
						$name = $ers["name"];
						$position = $ers["position"];;	
						$username = $ers["username"];;
					}
					else {}
					
					$cusBrief = "select fullname, dob, nrc, phoneno, email from customer where cus_id=" . $cusId;
					$cusRS = $conn->query($cusBrief);
					if($crs = $cusRS->fetch_assoc()) 
					{
						$fullname = $crs["fullname"];
						$dob = $crs["dob"];
						$nrc = $crs["nrc"];
						$phno = $crs["phoneno"];
						$cus_email = $crs["email"];												
					}
					else {}					
				
					$body = "<h3>Dear " . $username . ", </h3><br>"
							. "<h3> သင်တင်ထားသော &quot;" . $name . "&quot; ရှိ &quot;" . $position . "&quot; ရာထူးနေရာတွင် လာရောက်လျှောက်ထားသူ ရှိကြောင်း အသိပေးအပ်ပါသည်။ <h3>"
							. "<table>"
							. "<tr> <th colspan='2' align='center'> လျှောက်ထားသူ၏ ကိုယ်ရေး အကျဥ်း </th> </tr>" 
							. "<tr height='40'>"
							. 	"<td width='200'> နာမည် အပြည့်အစုံ </td>" 
							. 	"<td> " . $fullname . "</td>" 
							. "</tr>"
							. "<tr height='40'>"
							. 	"<td> မွေးသက္ကရာဇ် </td>" 
							. 	"<td> " . $dob . "</td>" 
							. "</tr>"
							. "<tr height='40'>"
							. 	"<td> မှတ်ပုံတင် နံပါတ် </td>" 
							. 	"<td> " . $nrc . "</td>" 
							. "</tr>"
							. "<tr height='40'>"
							. 	"<td> ဖုန်းနံပါတ် </td>" 
							. 	"<td> " . $phno . "</td>" 
							. "</tr>"
							. "<tr height='40'>"
							. 	"<td> အီးမေး </td>" 
							. 	"<td> " . $cus_email . "</td>" 
							. "</tr>"
							. "</table>" 
							. "<h3> အသေးစိတ်ကို Website ထဲတွင် ဝင်ရောက် ကြည့်ရှုနိုင်ပါသည်။ </h3> <br><br> Regards, <br> &copy; JobSeeker";//နောက်ကျရင် Local Server ထောင်ပြီး website link ထည့်ပေးမယ်
					
					
					try {
						// SMTP settings
						$mail->isSMTP();
						$mail->Host = $hostName;
						$mail->SMTPAuth = $smtpAuthFlag;
						$mail->Username = $emailUserName;
						$mail->Password = $pwd;
						$mail->SMTPSecure = $smtpSecureType;
						$mail->Port = $portNo;

						// Email
						$mail->setFrom($emailUserName, 'JobSeeker');
						$mail->addAddress($email);

						$mail->isHTML(true);
						$mail->CharSet = 'UTF-8';
						$mail->Encoding = 'base64';
						$mail->Subject = $subject;
						$mail->Body = $body;

						$mail->send();

						header("Location: ../applied.php?comName=" . $name . "&pos=" . $position);
						exit();

					} catch (Exception $e) {
						echo "Error: " . $mail->ErrorInfo;
					}
					
					
				}
				else if($age<$minAge)
				{
					
					header("location: ../Job Details.php?job_Id=" . $job_Id . "&ageErrMsg=သင်၏ အသက်သည် သင်လျှောက်လိုသော အလုပ်၏ အသက်အကန့်အသတ် ကို မပြည့်မှီပါ။");
										
				}
				else if($age>$maxAge)
				{
					header("location: ../Job Details.php?job_Id=" . $job_Id . "&ageErrMsg=သင်၏ အသက်သည် သင်လျှောက်လိုသော အလုပ်၏ အသက်အကန့်အသတ် ကို ကျော်လွန်နေပါသည်။");
				}
				
				
			} 			
		
		else
		{			
			header("location: ../customerLoginandRegister.php");
		}

?>
