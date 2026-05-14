<?php
	require '../PHPMailer/src/PHPMailer.php';
	require '../PHPMailer/src/SMTP.php';
	require '../PHPMailer/src/Exception.php';

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

		$id = isset($_GET['cusid']) ? (int)$_GET['cusid'] : 0;
		$cusName = isset($_GET['cusName']) ? $_GET['cusName'] : "";
		$email = "";
		$subject = "အကောင့်ဖျက်သိမ်းလိုက်ကြောင်း အသိပေး အကြောင်းကြားခြင်း";
		$body = "";
		
		$fullName = "";
		$dob = "";
		$NRC = "";
		$phoneNo = "";
		$education = "";
		$computer = "";
		$salary = 0;
		$prevJobs = "";
		$reportedCount = 0;
		$reportedSince = "";

		$hostName = "smtp.gmail.com";
		$smtpAuthFlag = true;
		$emailUserName = "jobseeker.noreply@gmail.com";
		$pwd = "vwoh anhs mfcb cnxv";
		$smtpSecureType = "tls";
		$portNo = 587;
		
        $conn = new mysqli("localhost", "root", "root", "job_seeker");
			
		$mail = new PHPMailer(true);

			$emailSelect = "select * from customer where cus_id=$id";			
			$ers = $conn->query($emailSelect);
			while($rse = $ers->fetch_assoc())
			{
				$email = $rse["email"];
				$fullName = $rse["FullName"];
				$dob = $rse["dob"];
				$NRC = $rse["NRC"];
				$phoneNo = $rse["phoneNo"];
				$education = $rse["education"];
				$computer = $rse["computer"];
				$prevJobs = $rse["prevJobs"];
				$salary = $rse["salary"];
				$reportedCount = $rse["reportedCount"];
				$reportedSince = $rse["reportedSince"];
			}
			
			
			$deleteQuery = "delete from customer where cus_id=$id";
			
			$conn->query($deleteQuery);
			
			$selectQuery = "select * from userdocumentation where cusUserName='$cusName'";
			
			$ResultSet = $conn->query($selectQuery);
			
			while($rs = $ResultSet->fetch_assoc())
			{
				$filename = $rs["filename"];
				$deleteQuery = "delete from userdocumentation where filename='$filename'";				
				$conn->query($deleteQuery);
				$fullfilename = "./userDocumentation/".$filename;
				unlink($fullfilename);  //file to be delete 
			}
			
			$body = "<h3>Dear " . $cusName . ", </h3><br>JobSeeker website ရှိ သင်၏ အကောင့်အချက်အလက်များ သို့မဟုတ် ကိုယ်ရေးအချက်အလက်များ မူမမှန်၊ မှားယွင်း နေပါသည်ဟု တိုင်ကြားခံရမှုအပေါ် အချိန်ကြာမြင့်စွာ ကိုယ်ရေးအချက်အလက်များ ပြန်လည်ပြင်ဆင်ခြင်းမရှိသောကြောင့်  သို့မဟုတ် အကောင့်အချက်အလက်များ သို့မဟုတ် ကိုယ်ရေးအချက်အလက်များ မူမမှန်၊ မှားယွင်း နေပါသည်ဟု တိုင်ကြားခံရမှု များပြား လာသောကြောင့် သင်၏ အကောင့်ကို ဖျက်သိမ်းပြစ်ရန် JobSeeker Admin team မှ ဆုံးဖြတ်လိုက်ကြောင်း အသိပေး အကြောင်းကြားအပ်ပါတယ်။ "
			. "<br><br> သင်ဖြည့်သွင်းထားခဲ့သော အကောင့်အချက်အလက်များ"
					. "<table>"
					. "<tr>"
					. "<td> နာမည်အပြည့်အစုံ: </td><td>" . $fullName . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> မွေးသက္ကရာဇ်: </td><td>" . $dob . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> မှတ်ပုံတင်အမှတ်: </td><td>" . $NRC . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> ဖုန်းနံပါတ်: </td><td>" . $phoneNo . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> အီးမေးလ်: </td><td>" . $email . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> ပညာအရည်အချင်း: </td><td>" . $education . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> ကွန်ပျူတာတက်ကျွမ်းမှုအဆင့်: </td><td>" . $computer . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> မျှော်မှန်းလစာ: </td><td>" . $salary . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> အရင်တုန်းက လုပ်ဖူးသောအလုပ်များ: </td><td>" . $prevJobs . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> တိုင်ကြားခံရသော အကြိမ်အရေအတွက်: </td><td>" . $reportedCount . " ကြိမ် </td>"
					. "</tr>"
					. "<tr>"
					. "<td colspan=2> သင်သည် " . $reportedSince . "မှစ၍ တိုင်ကြားခံထားရတာ ဖြစ်ပြီး၊ တိုင်ကြားခံထားရမှုမှာ ရက်ပေါင်း ";
						
			$days=0;
			$rpSinceLD = DateTime::createFromFormat('Y-m-d', $reportedSince);
			$today = new DateTime();
			$p = $rpSinceLD->diff($today);
			$days = $p->days;
			$days++;

			$body.= $days . " ရက် ရှိနေပြီ ဖြစ်ပါသည်။</td>"
					. "</tr>"
					."</table>"
					."<br><br> မှန်ကန်သော အချက်အလက်များဖြည့်သွင်းကာ အကောင့်ထပ်မံဖွင့်၍ အသုံးပြုရန် ဖိတ်ခေါ်ပါတယ်။ <br><br><br> JobSeeker Website ကို အသုံပြုခြင်းအတွက် ကျေးဇူးအထူးတင်ရှိပါသည်။";
			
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

						header("Location: ../users.php?");
						exit();

					} catch (Exception $e) {
						echo "Error: " . $mail->ErrorInfo;
					}
			

?>
