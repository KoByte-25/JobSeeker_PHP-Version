<?php
    require '../PHPMailer/src/PHPMailer.php';
	require '../PHPMailer/src/SMTP.php';
	require '../PHPMailer/src/Exception.php';

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

        $cusid = isset($_GET['cusid']) ? intval($_GET['cusid']) : 0;
		$email="";
		$subject = "သတိပေးခြင်း";
		$body = "";
		
        $hostName = "smtp.gmail.com";
		$smtpAuthFlag = true;
		$emailUserName = "jobseeker.noreply@gmail.com";
		$pwd = "vwoh anhs mfcb cnxv";
		$smtpSecureType = "tls";
		$portNo = 587;

        $mail = new PHPMailer(true);
		                            
        $conn = new mysqli("localhost", "root", "root", "job_seeker");
			
			$selectQuery = "select * from customer where Cus_Id=$cusid";
			
			$ResultSet  = $conn->query($selectQuery);
			while($rs = $ResultSet->fetch_assoc())
			{
				$email = $rs["email"];
				$body = "<h3>Dear " . $rs["cusUserName"] . ", </h3><br>သင်တင်ထားသော ကိုယ်ရေးအချက်အလက်များ မူမမှန်၊ မှားယွင်းနေကြောင်း တိုင်ကြားခံထားရပါသည်။"
						. "<br><br> သင်ဖြည့်သွင်းထားခဲ့သော အကောင့်အချက်အလက်များ"
						. "<table>"
						. "<tr>"
						. "<td> နာမည်အပြည့်အစုံ: </td><td>" . $rs["FullName"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> မွေးသက္ကရာဇ်: </td><td>" . $rs["dob"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> မှတ်ပုံတင်အမှတ်: </td><td>" . $rs["NRC"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> ဖုန်းနံပါတ်: </td><td>" . $rs["phoneNo"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> အီးမေးလ်: </td><td>" . $rs["email"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> ပညာအရည်အချင်း: </td><td>" . $rs["education"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> ကွန်ပျူတာတက်ကျွမ်းမှုအဆင့်: </td><td>" . $rs["computer"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> မျှော်မှန်းလစာ: </td><td>" . $rs["salary"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> အရင်တုန်းက လုပ်ဖူးသောအလုပ်များ: </td><td>" . $rs["prevJobs"] . "</td>"
						. "</tr>"
						. "<tr>"
						. "<td> တိုင်ကြားခံရသော အကြိမ်အရေအတွက်: </td><td>" . $rs["reportedCount"] . " ကြိမ် </td>"
						. "</tr>"
						. "<tr>"
						. "<td colspan=2> သင်သည် " . $rs["reportedSince"] . "မှစ၍ တိုင်ကြားခံထားရတာ ဖြစ်ပြီး၊ တိုင်ကြားခံထားရမှုမှာ ရက်ပေါင်း ";
						
				$days=0;
    			$rpSince = $rs["reportedSince"];
				$rpSinceLD = DateTime::createFromFormat('Y-m-d', $rpSince);
				$today = new DateTime();
				$p = $rpSinceLD->diff($today);
				$days = $p->days;
				$days++;
                
				$body.= $days . " ရက် ရှိနေပြီ ဖြစ်ပါသည်။</td>"
						. "</tr>"
						. "</table>"
						."<br><br>မှန်ကန်သော ကိုယ်ရေးအချက်အလက်များ ပြန်လည်ပြင်ဆင်ပြီး တင်ပေးပါရန် အကြံပြုလိုပါတယ်။ မှန်ကန်သော ကိုယ်ရေးအချက်အလက်များအား အချိန်ကြာမြင့်စွာ ပြန်လည်ပြင်ဆင်ခြင်းမပြုပါက သို့မဟုတ် ကိုယ်ရေးအချက်အလက်များ မှားယွင်းသည်ဟု မကြာခဏ တိုင်ကြားခံရပါ JobSeeker Admin Team မှ သင့်၏ account ကိုဖျတ်သိမ်းနိုင်ကြောင်း သတိပေး အကြောင်းကြားအပ်ပါသည်။"
						. "<br><br><br> JobSeeker Website ကို အသုံပြုခြင်းအတွက် ကျေးဇူးအထူးတင်ရှိပါသည်။";
				
			}
						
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

					} catch (Exception $e) {
						echo "Error: " . $mail->ErrorInfo;
					}

            header("Location: ../users.php");		
?>
