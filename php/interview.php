<?php	
	require '../PHPMailer/src/PHPMailer.php';
	require '../PHPMailer/src/SMTP.php';
	require '../PHPMailer/src/Exception.php';

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

		$hostName = "smtp.gmail.com";
		$smtpAuthFlag = true;
		$emailUserName = "jobseeker.noreply@gmail.com";
		$pwd = "vwoh anhs mfcb cnxv";
		$smtpSecureType = "tls";
		$portNo = 587;

		$job_id = isset($_POST["job_id"]) ? (int)$_POST["job_id"] : 0;
		$cus_id = isset($_POST["cus_id"]) ? (int)$_POST["cus_id"] : 0;
		$startDate = isset($_POST["startDate"]) ? $_POST["startDate"] : "";
		$timeStr = isset($_POST["startTime"]) ? $_POST["startTime"] : "";
		$startTime = null;
		$mysqlTime = null;
		if($timeStr != null && !empty($timeStr)) {
    		$startTime = DateTime::createFromFormat('H:i', $timeStr);
    		$mysqlTime = $startTime->format('H:i:s'); 
		}
		
		$source = isset($_POST["source"]) ? $_POST["source"] : "";
		$website = null;
		$refId = null;
		$location = null;
	    if ($source == "online") {
	    	if($_POST["website"] == null)
	    	{
	    		$website = null;
	    	}
	    	else
	    	{
		        $website = $_POST["website"];
	    	}
	    	
	    	if($_POST["refId"] == null)
	    	{
	    		$refId = null;
	    	}
	    	else
	    	{
	    		$refId = $_POST["refId"];
	    	}
	    } 
	    
	    else if ($source == "offline") {
	    	if($_POST["location"] == null)
	    	{
	    		$location = null;
	    	}
	    	else 
	    	{
	    		$location = $_POST["location"];
	    	}
	    }
	    
	    $email = "";
	    $username = "";
	    $subject = "အလုပ်အင်တာဗျူး ခေါ်ထားကြောင်း အသိပေးအကြောင်းကြားခြင်း";
		$body = "";
		$name = "";
		$pos = "";
		$formattedTime = "";
		
		$conn = new mysqli("localhost", "root", "root", "job_seeker");

		$mail = new PHPMailer(true);
			
			$insertQuery = "insert into interview value('$job_id', '$cus_id', '$startDate', '$mysqlTime', '$location', '$website', '$refId')";

			$conn->query($insertQuery);					
			
			$emailSelect = "select email, cusUserName from customer where cus_id=".$cus_id;
			
			$emailRS = $conn->query($emailSelect);
			if($ers = $emailRS->fetch_assoc()) 
			{
				$email = $ers['email'];
				$username = $ers['cusUserName'];
			}
			else {}
			
			$jobSelect = "select Company_Name, Position from jobs where job_id=".$job_id;
			$jobRS = $conn->query($jobSelect);
			if($jrs = $jobRS->fetch_assoc())
			{
				$name = $jrs['Company_Name'];
				$pos = $jrs['Position'];
			}
			else {}
			
			$body = "<h3>Dear " . $username . ",</h3><br>"
					. "<h3> သင်လျှောက်ထားသော &quot;" . $name . "&quot; ရှိ &quot;" . $pos . "&quot; ရာထူးနေရာအတွက် အင်တာဗျူးခေါ်ထားကြောင်း အသိပေးအပ်ပါသည်။ <h3>"
					. "<table>"
					. "<tr> <th colspan='2' align='center'> အင်တာဗျူး အချက်အလက် အကျဥ်း </th> </tr>" 
					. "<tr height='40'>"
					. 	"<td width='200'> နေ့ရက် </td>" 
					. 	"<td> " . $startDate . "</td>" 
					. "</tr>"
					. "<tr height='40'>"
					. 	"<td> အချိန် </td>" 
					. 	"<td> " . $timeStr . "</td>" 
					. "</tr>";
			
			if($location == null)
			{
				$body .= "<tr height='40'>"
						. 	"<td> " . $website . "'s Link </td>" 
						. 	"<td> " . $refId . "</td>" 
						. "</tr>"						
						. "</table>" 
						. "<h3> အသေးစိတ်ကို Website ထဲတွင် ဝင်ရောက် ကြည့်ရှုနိုင်ပါသည်။ </h3><br><br> Regards, <br> &copy; JobSeeker";//နောက်ကျရင် Local Server ထောင်ပြီး website link ထည့်ပေးမယ်
			}
			else
			{
				$body .= "<tr height='40'>"
						. 	"<td> နေရာ </td>" 
						. 	"<td> " . $location . "</td>" 
						. "</tr>"						
						. "</table>" 
						. "<h3> အသေးစိတ်ကို Website ထဲတွင် ဝင်ရောက် ကြည့်ရှုနိုင်ပါသည်။ </h3><br><br> Regards, <br> &copy; JobSeeker";//နောက်ကျရင် Local Server ထောင်ပြီး website link ထည့်ပေးမယ်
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

						header("Location: ../company_home.php");
						exit();

					} catch (Exception $e) {
						echo "Error: " . $mail->ErrorInfo;
					}

?>
