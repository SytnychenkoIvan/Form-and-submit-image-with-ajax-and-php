<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

	use PHPMailer\PHPMailer\PHPMailer;
	use PHPMailer\PHPMailer\Exception;

	require 'phpmailer/src/Exception.php';
	require 'phpmailer/src/PHPMailer.php';
	require 'phpmailer/src/SMTP.php';

	$mail = new PHPMailer(true);
	$mail->CharSet = 'UTF-8';
	$mail->setLanguage('ru', 'phpmailer/language/');
	$mail->IsHTML(true);

	
	$mail->SMTPDebug = 0;

	$mail->isSMTP();                                            //Send using SMTP
	$mail->Host       = 'sandbox.smtp.mailtrap.io';                     //Set the SMTP server to send through
	$mail->SMTPAuth   = true;                                   //Enable SMTP authentication
	$mail->Username   = '642d9db8489cf0';                     //SMTP username
	$mail->Password   = '4157a20efc829a';                            //SMTP password
	$mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;            //Enable implicit TLS encryption
	$mail->Port       = 587;                 
	

	//Від кого лист
	$mail->setFrom('from@gmail.com', 'Фрілансер по життю'); // Вказати потрібний E-mail
	//Кому відправити
	$mail->addAddress('sytnychenkoivan@gmail.com'); // Вказати потрібний E-mail
	//Тема листа
	$mail->Subject = 'Вітання! Це "Фрілансер по життю"';

	
	
	//Тіло листа
	$body = '<h1>Зустрічайте супер листа!</h1>';
	
	if(trim(!empty($_POST['email']))){
		$body.=$_POST['email'];
		}	
		
		if (!empty($_POST['message'])) {
			$body .= '<p><strong>Повідомлення:</strong> ' . $_POST['message'] . '</p>';
			}
			
			$hand = "Права";
			if($_POST['hand'] == "left"){
				$hand = "Ліва";
			}
			//Прикріпити файл
			
	$uploadDir = __DIR__ . "/files/sendmail/attachments/";

if (!is_dir($uploadDir)) {
	mkdir($uploadDir, 0777, true);
}

if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

	$filePath = $uploadDir . $_FILES['image']['name'];

	if (copy($_FILES['image']['tmp_name'], $filePath)) {
		$mail->addAttachment($filePath);
		$body .= '<p><strong>Фото у додатку</strong></p>';
	}
}

	// if (!empty($_FILES['image']['tmp_name'])) {
	// 	//шлях завантаження файлу
	// 	$filePath = __DIR__ . "/files/sendmail/attachments/" . $_FILES['image']['name']; 
	// 	//грузимо файл
		
	// 	if (copy($_FILES['image']['tmp_name'], $filePath)){
	// 		$fileAttach = $filePath;
	// 		$body.='<p><strong>Фото у додатку</strong>';
	// 		$mail->addAttachment($fileAttach);
	// 	}
	// }
	

	$mail->Body = $body;

	//Відправляємо
	if (!$mail->send()) {
		$message = 'Помилка';
	} else {
		$message = 'Дані надіслані!';
	}

	$response = ['message' => $message];

	header('Content-type: application/json');
	echo json_encode($response);
?>