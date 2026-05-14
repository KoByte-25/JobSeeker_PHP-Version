<?php
	require '../PHPMailer/src/PHPMailer.php';
	require '../PHPMailer/src/SMTP.php';
	require '../PHPMailer/src/Exception.php';

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

		$id = isset($_GET['caid']) ? intval($_GET['caid']) : 0;
		$comUserName = "";
		$phNo = "";
		$email = "";
		
		$subject = "အကောင့်ဖျက်သိမ်းလိုက်ကြောင်း အသိပေး အကြောင်းကြားခြင်း";
		$body = "";	
		
		$hostName = "smtp.gmail.com";
		$smtpAuthFlag = true;
		$emailUserName = "jobseeker.noreply@gmail.com";
		$pwd = "vwoh anhs mfcb cnxv";
		$smtpSecureType = "tls";
		$portNo = 587;

		$mail = new PHPMailer(true);

		
        $conn = new mysqli("localhost", "root", "root", "job_seeker");
			
			$emailSelect = "select * from company_account where Com_Acc_Id=$id";
			
			$emailSelectRS = $conn->query($emailSelect);
			while($esrs = $emailSelectRS->fetch_assoc())
			{
				$comUserName = $esrs["Com_User_Name"];
				$phNo = $esrs["phNo"];
				$email = $esrs["email"];			
			}
			
			$deleteQuery = "delete from company_account where Com_Acc_Id=$id";
			
			$conn->query($deleteQuery);
			
			$body = "<h1> Dear " . $comUserName . "</h1>"
					."သင်၏ ကုမ္ပဏီအကောင့် အချက်အလက်များ မူမမှန်၊ မှားယွင်း နေပါသည်ဟု JobSeeker Admin Team မှ ဆုံးဖြတ်လိုက်သောကြောင့် သင့်ရဲ့  ကုမ္ပဏီ Account ကို ဖျက်သိမ်းလိုက်ကြောင်း အသိပေး အကြောင်းကြားအပ်ပါတယ်။"
					."<br> သင်၏ ကုမ္ပဏီအကောင့် အချက်အလက်များ"
					. "<table>"
					. "<tr>"
					. "<td> ကုမ္ပဏီ ဖုန်းနံပါတ်: </td><td>" . $phNo . "</td>"
					. "</tr>"
					. "<tr>"
					. "<td> ကုမ္ပဏီ email: </td><td>" . $email . "</td>"
					. "</tr>"
					. "</table>"
					. "<br><br>မှန်ကန်သော အချက်အလက်များဖြည့်သွင်းကာ အကောင့်ထပ်မံဖွင့်၍ အသုံးပြုရန် ဖိတ်ခေါ်ပါတယ်။"
					. "<br><br><br>JobSeeker Website ကို အသုံပြုခြင်းအတွက် ကျေးဇူးအထူးတင်ရှိပါသည်။";
			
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

			header("Location: ../companies.php");

?>
