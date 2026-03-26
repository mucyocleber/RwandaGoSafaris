<?php
// Mail Configuration Options

// Option 1: Using PHPMailer (Recommended)
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendVerificationEmail($to_email, $to_name, $verification_link) {
    $mail = new PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Gmail SMTP
        $mail->SMTPAuth   = true;
        $mail->Username   = 'your-email@gmail.com'; // Your Gmail
        $mail->Password   = 'your-app-password';    // Gmail App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        
        // Recipients
        $mail->setFrom('your-email@gmail.com', 'RwandaGo');
        $mail->addAddress($to_email, $to_name);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Verify Your RwandaGo Account';
        $mail->Body = "
        <div style='font-family:Arial,sans-serif;max-width:600px;margin:0 auto;padding:20px'>
            <h2 style='color:#10b981'>Welcome to RwandaGo!</h2>
            <p>Hi <strong>$to_name</strong>,</p>
            <p>Please verify your email by clicking the button below:</p>
            <div style='text-align:center;margin:30px 0'>
                <a href='$verification_link' style='background:#10b981;color:white;padding:12px 30px;text-decoration:none;border-radius:5px'>Verify Email</a>
            </div>
        </div>";
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

// Option 2: Simple PHP mail() function
function sendSimpleMail($to_email, $to_name, $verification_link) {
    $subject = "Verify Your RwandaGo Account";
    $message = "Hi $to_name,\n\nPlease verify your email by clicking this link:\n$verification_link";
    $headers = "From: RwandaGo <noreply@yourdomain.com>";
    
    return mail($to_email, $subject, $message, $headers);
}
?>