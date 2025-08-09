<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $mail = new PHPMailer(true);

    try {
        // إعدادات السيرفر
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'بريدك@gmail.com'; // ضع بريدك
        $mail->Password = 'كلمة مرور التطبيق'; // مش كلمة المرور العادية، لازم تعمل App Password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        // المرسل
        $mail->setFrom($_POST['email'], $_POST['name']);
        $mail->addAddress('بريدك@gmail.com'); // البريد الذي سيستقبل الرسائل

        // المحتوى
        $mail->isHTML(true);
        $mail->Subject = 'رسالة جديدة من نموذج Vigro';
        $mail->Body = nl2br("الاسم: {$_POST['name']}\nالبريد: {$_POST['email']}\nالرسالة:\n{$_POST['message']}");

        $mail->send();
        echo "✅ تم إرسال الرسالة بنجاح.";
    } catch (Exception $e) {
        echo "❌ لم يتم إرسال الرسالة. الخطأ: {$mail->ErrorInfo}";
    }
}
?>
