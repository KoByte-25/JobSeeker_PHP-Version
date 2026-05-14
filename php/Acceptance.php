<?php
	require '../PHPMailer/src/PHPMailer.php';
	require '../PHPMailer/src/SMTP.php';
	require '../PHPMailer/src/Exception.php';

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

		$jid = isset($_GET['job_id']) ? (int)$_GET['job_id'] : 0;
		$flag = isset($_GET['flag']) ? $_GET['flag'] : '';
		$comUserName = "";		
		$email = "";
		$jobInfo = "";
		$subject = "သင်တင်ပြထားသော လုပ်ငန်း အချက်အလက်များအား JobSeeker Admin Team မှ ကြည့်ရှူစစ်ဆေးပြီးကြောင်း အသိပေးအကြောင်းကြားခြင်း";
		$body = "";
		
		$hostName = "smtp.gmail.com";
		$smtpAuthFlag = true;
		$emailUserName = "jobseeker.noreply@gmail.com";
		$pwd = "vwoh anhs mfcb cnxv";
		$smtpSecureType = "tls";
		$portNo = 587;

		$mail = new PHPMailer(true);

		$conn = new mysqli("localhost", "root", "root", "job_seeker");
			
			$updateQuery = "update jobs set acceptance='$flag' where Job_Id=$jid";
						
			$conn->query($updateQuery);
			
			$emailSelect = "select company_account.Com_User_Name as cUN, company_account.email as cEM from company_account, jobs where company_account.Com_Acc_Id=jobs.Com_Acc_Id and Job_Id=$jid";
			
			$emailRS = $conn->query($emailSelect);
			while($ers = $emailRS->fetch_assoc())
			{
				$comUserName = $ers["cUN"];
				$email = $ers["cEM"];
			}
			
			$jobInfoSelect = "select * from jobs where Job_Id=$jid";
			
			$jobInfoRS = $conn->query($jobInfoSelect);
			while($jirs = $jobInfoRS->fetch_assoc())
			{
				$jobInfo .= "<br>သင်တင်ပြထားသော လုပ်ငန်း အချက်အလက်"
						."<table>"
						."<tr>"
						."<td> ကုမ္ပဏီ နာမည်/ဆိုင်နာမည်: </td><td>" . $jirs["Company_Name"] . "</td>"
						."</tr>"
						."<tr>"
						."<td> ရာထူးနေရာ: </td><td>" . $jirs["Position"] . "</td>"
						."</tr>"
						."<tr>"
						."<td> တည်နေရာ: </td><td>" . $jirs["Location"] ."၊ " . $jirs["township"] . "</td>"
						."</tr>";
				
				if($jirs["monthlyOrdaily"] == "နေ့စား")
				{
					$jobInfo .= "<tr>"
							."<td> နေ့စား လုပ်အားခ: </td><td>" . $jirs["salary"] . "</td>"
							."</tr>";
				}
				else
				{
					$jobInfo .= "<tr>"
							."<td> အခြေခံ လစာ: </td><td>" . $jirs["salary"] . "</td>"
							."</tr>";
				}
						
				$jobInfo .= "<tr>"
						."<td> အသက် အကန့်အသတ်: </td><td>" . $jirs["minAge"] . "နှစ် မှ" . $jirs["maxAge"] . "နှစ် အတွင်း" . "</td>"
						."</tr>"
						."<tr>"
						."<td> အလုပ်လုပ်ကိုင်ရန် လိုအပ်ချက်များ: </td><td>" . $jirs["job_requirements"] . "</td>"
						."</tr>"
						."<tr>"
						."<td> အလုပ်ချိန်: </td><td>" . $jirs["working_hours"] . "</td>"
						."</tr>"
						. "</table>";
			}
			
			$body .= "<h1> Dear " . $comUserName ." </h1>";
			if($flag == "accepted")
			{
				$body .= " သင်တင်ပြထားသော လုပ်ငန်း အချက်အလက်များအား JobSeeker Admin Team မှ ကြည့်ရှူစစ်ဆေးပြီး ဖြစ်ပါသည်။ယခုမှစ၍ သင့်လုပ်ငန်းအား JobSeeker website ထဲတွင် မြင်တွေ့နိုင်ပြီဖြစ်ပြီး သင့်လုပ်ငန်းအား လာရောက်လျှောက်ထားသူများ ရှိပါက အသေးစိတ် ကို website ထဲတွင် ဝင်ရောက်ကြည့်ရှူနိုင်ပါပြီ။"
						. $jobInfo . "<br><br>JobSeeker Website ကို အသုံပြုခြင်းအတွက် ကျေးဇူးအထူးတင်ရှိပါသည်။";
				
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
			}
			else
			{
				$body .= "သင်တင်ပြထားသော လုပ်ငန်း အချက်အလက်များအား JobSeeker Admin Team မှ ကြည့်ရှူစစ်ဆေးပြီး ဖြစ်ပါသည်။"
						. "သင့်လုပ်ငန်းအချက်အလက် တစ်စုံတစ်ရာမှားယွင်းနေသည်ဟု JobSeeker Admin Team မှယူဆသောကြောင့် ပယ်ဖျက်လိုက်ပါသည်။"
						. $jobInfo . "<br>မှန်ကန်သော လုပ်ငန်းအချက်လက်များ ပြန်လည်ပြင်ဆင်ပြီး ထပ်မံတင်ပြပေးပါရန် မေတ္တာရပ်ခံအပ်သည်။<br><br>JobSeeker Website ကို အသုံပြုခြင်းအတွက် ကျေးဇူးအထူးတင်ရှိပါသည်။";
				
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

			}
			
			header("Location: ../requestedjobs.php");
			exit();
?>
