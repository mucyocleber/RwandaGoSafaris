<?php
session_start();
error_reporting(0);
include('includes/config.php');

if(isset($_POST['submit50'])) {
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $newpassword = md5($_POST['newpassword']);
    
    $sql = "SELECT EmailId FROM tblusers WHERE EmailId=:email and MobileNumber=:mobile";
    $query = $dbh->prepare($sql);
    $query->bindParam(':email', $email, PDO::PARAM_STR);
    $query->bindParam(':mobile', $mobile, PDO::PARAM_STR);
    $query->execute();
    $results = $query->fetchAll(PDO::FETCH_OBJ);
    
    if($query->rowCount() > 0) {
        $con = "UPDATE tblusers SET Password=:newpassword WHERE EmailId=:email AND MobileNumber=:mobile";
        $chngpwd1 = $dbh->prepare($con);
        $chngpwd1->bindParam(':email', $email, PDO::PARAM_STR);
        $chngpwd1->bindParam(':mobile', $mobile, PDO::PARAM_STR);
        $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        $chngpwd1->execute();
        $msg = "Your password has been successfully changed";
    } else {
        $error = "Invalid email or mobile number";    
    }
}
?>

<!DOCTYPE HTML>
<html>
<head>
<title>Rwanda Tourism | Password Recovery</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<meta name="keywords" content="Rwanda Tourism Management System" />

<style>
:root {
    --rwanda-green: #20603d;
    --rwanda-yellow: #fcd217;
    --rwanda-blue: #00a1de;
    --light-gray: #f8f9fa;
    --dark-gray: #343a40;
    --white: #ffffff;
}

body {
    font-family: 'Poppins', sans-serif;
    background-color: var(--light-gray);
    color: var(--dark-gray);
    line-height: 1.6;
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 15px;
}

.recovery-container {
    background: var(--white);
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    padding: 30px;
    margin: 50px auto;
    max-width: 500px;
    border-top: 5px solid var(--rwanda-green);
}

.page-title {
    color: var(--rwanda-green);
    text-align: center;
    margin-bottom: 30px;
    font-weight: 700;
}

.form-group {
    margin-bottom: 20px;
}

.form-group label {
    display: block;
    margin-bottom: 8px;
    font-weight: 500;
    color: var(--dark-gray);
}

.form-control {
    width: 100%;
    padding: 12px 15px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 16px;
    transition: all 0.3s;
}

.form-control:focus {
    border-color: var(--rwanda-blue);
    box-shadow: 0 0 0 3px rgba(0,161,222,0.1);
    outline: none;
}

.btn-primary {
    background-color: var(--rwanda-green);
    color: white;
    border: none;
    padding: 12px 20px;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    width: 100%;
    transition: all 0.3s;
}

.btn-primary:hover {
    background-color: #16462d;
    transform: translateY(-2px);
}

.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 6px;
}

.alert-error {
    background-color: #f8d7da;
    color: #721c24;
    border-left: 4px solid #dc3545;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border-left: 4px solid #28a745;
}

.cultural-accent {
    height: 4px;
    background: linear-gradient(90deg, var(--rwanda-green), var(--rwanda-yellow));
    margin: 20px 0;
    border-radius: 2px;
}

@media (max-width: 576px) {
    .recovery-container {
        margin: 20px auto;
        padding: 20px;
    }
}
</style>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<?php include('includes/header.php');?>

<div class="container">
    <div class="recovery-container">
        <h2 class="page-title">
            <i class="fas fa-key"></i> Password Recovery
        </h2>
        
        <div class="cultural-accent"></div>
        
        <?php if($error){ ?>
            <div class="alert alert-error">
                <strong><i class="fas fa-exclamation-circle"></i> Error:</strong> <?php echo htmlentities($error); ?>
            </div>
        <?php } else if($msg){ ?>
            <div class="alert alert-success">
                <strong><i class="fas fa-check-circle"></i> Success:</strong> <?php echo htmlentities($msg); ?>
            </div>
        <?php } ?>
        
        <form name="chngpwd" method="post" onSubmit="return valid();">
            <div class="form-group">
                <label for="email"><i class="fas fa-envelope"></i> Registered Email</label>
                <input type="email" name="email" class="form-control" id="email" placeholder="Enter your registered email" required>
            </div>
            
            <div class="form-group">
                <label for="mobile"><i class="fas fa-mobile-alt"></i> Registered Mobile Number</label>
                <input type="text" name="mobile" class="form-control" id="mobile" placeholder="Enter your registered mobile number" required>
            </div>
            
            <div class="form-group">
                <label for="newpassword"><i class="fas fa-lock"></i> New Password</label>
                <input type="password" class="form-control" name="newpassword" id="newpassword" placeholder="Enter new password" required>
            </div>
            
            <div class="form-group">
                <label for="confirmpassword"><i class="fas fa-lock"></i> Confirm Password</label>
                <input type="password" class="form-control" name="confirmpassword" id="confirmpassword" placeholder="Confirm new password" required>
            </div>
            
            <button type="submit" name="submit50" class="btn-primary">
                <i class="fas fa-sync-alt"></i> Reset Password
            </button>
        </form>
    </div>
</div>

<?php include('includes/footer.php');?>

<script>
function valid() {
    if(document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value) {
        alert("New Password and Confirm Password do not match!");
        document.chngpwd.confirmpassword.focus();
        return false;
    }
    
    // Additional password strength validation
    var password = document.chngpwd.newpassword.value;
    if(password.length < 8) {
        alert("Password must be at least 8 characters long");
        return false;
    }
    
    return true;
}
</script>
</body>
</html>