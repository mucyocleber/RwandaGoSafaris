<?php
session_start();
include('includes/config.php');
error_reporting(0);

if(isset($_GET['token'])) {
    $token = $_GET['token'];
    
    // Check if token exists and is not expired
    $sql = "SELECT * FROM tblusers WHERE verification_token=:token AND email_verified=0";
    $query = $dbh->prepare($sql);
    $query->bindParam(':token', $token, PDO::PARAM_STR);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);
    
    if($result) {
        // Verify the email
        $sql = "UPDATE tblusers SET email_verified=1, verification_token=NULL WHERE verification_token=:token";
        $query = $dbh->prepare($sql);
        $query->bindParam(':token', $token, PDO::PARAM_STR);
        $query->execute();
        
        $_SESSION['flash_success'] = "Email verified successfully! You can now sign in.";
    } else {
        $_SESSION['flash_error'] = "Invalid or expired verification link.";
    }
} else {
    $_SESSION['flash_error'] = "No verification token provided.";
}

header('Location: index.php');
exit;
?>