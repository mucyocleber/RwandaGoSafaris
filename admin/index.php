<?php
session_start();
include('includes/config.php');

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    if (function_exists('random_bytes')) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    } elseif (function_exists('openssl_random_pseudo_bytes')) {
        $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
    } else {
        $_SESSION['csrf_token'] = bin2hex(substr(str_shuffle('abcdefghijklmnopqrstuvwxyz0123456789'), 0, 32));
    }
}

$error = '';
$postedUsername = '';

if (isset($_POST['login'])) {
    $token = isset($_POST['csrf_token']) ? $_POST['csrf_token'] : '';
    if (!hash_equals($_SESSION['csrf_token'], $token)) {
        $error = 'Session expired or invalid request. Please try again.';
    } else {
        $postedUsername = trim($_POST['username'] ?? '');
        $passwordInput  = $_POST['password'] ?? '';

        // Keep original md5 for compatibility with existing DB
        $password = md5($passwordInput);
        $sql = "SELECT UserName,Password FROM tbladmin WHERE UserName=:uname and Password=:password";
        $query = $dbh->prepare($sql);
        $query->bindParam(':uname', $postedUsername, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->execute();

        if ($query->rowCount() > 0) {
            if (session_status() === PHP_SESSION_ACTIVE) {
                session_regenerate_id(true);
            }
            $_SESSION['alogin'] = $postedUsername;

            // Rotate CSRF token after login
            if (function_exists('random_bytes')) {
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            } elseif (function_exists('openssl_random_pseudo_bytes')) {
                $_SESSION['csrf_token'] = bin2hex(openssl_random_pseudo_bytes(32));
            } else {
                $_SESSION['csrf_token'] = bin2hex(substr(str_shuffle('abcdefghijklmnopqrstuvwxyz0123456789'), 0, 32));
            }

            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>🚀 RwandaGo & Safaris | Admin Portal</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css"/>
    
    <style>
        body { font-family: 'Inter', system-ui, sans-serif; }
        
        .neural-bg {
            background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
            position: relative;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .smart-input {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
        }
        
        .smart-input:focus {
            border-color: #22c55e;
            box-shadow: 0 0 20px rgba(34, 197, 94, 0.2);
            background: rgba(255, 255, 255, 1);
            outline: none;
        }
        
        .cta-button {
            background: linear-gradient(135deg, #22c55e, #16a34a);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        
        .cta-button::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }
        
        .cta-button:hover::before {
            left: 100%;
        }
        
        .cta-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(34, 197, 94, 0.4);
        }
        
        .floating-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }
        
        .shape {
            position: absolute;
            border-radius: 50%;
            background: linear-gradient(45deg, rgba(34, 197, 94, 0.1), rgba(0, 255, 136, 0.1));
            animation: float 8s ease-in-out infinite;
        }
        
        .shape:nth-child(1) { width: 80px; height: 80px; top: 10%; left: 10%; animation-delay: 0s; }
        .shape:nth-child(2) { width: 120px; height: 120px; top: 70%; right: 10%; animation-delay: 2s; }
        .shape:nth-child(3) { width: 60px; height: 60px; bottom: 20%; left: 20%; animation-delay: 4s; }
        .shape:nth-child(4) { width: 100px; height: 100px; top: 30%; right: 30%; animation-delay: 6s; }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        @keyframes slideUp {
            0% { opacity: 0; transform: translateY(30px); }
            100% { opacity: 1; transform: translateY(0); }
        }
        
        .reveal {
            opacity: 0;
            transform: translateY(30px);
            animation: slideUp 0.8s ease-out forwards;
        }
        
        .reveal-delay-1 { animation-delay: 0.2s; }
        .reveal-delay-2 { animation-delay: 0.4s; }
        .reveal-delay-3 { animation-delay: 0.6s; }
    </style>
</head>
<body class="neural-bg min-h-screen">
    <!-- Floating Shapes -->
    <div class="floating-shapes">
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
        <div class="shape"></div>
    </div>

    <div class="min-h-screen flex items-center justify-center px-4 py-12 relative z-10">
        <div class="glass-card rounded-3xl shadow-2xl w-full max-w-md p-8 reveal">
            <!-- Header -->
            <div class="text-center mb-8 reveal-delay-1">
                <div class="w-16 h-16 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                    <i class="fas fa-shield-halved text-white text-2xl"></i>
                </div>
                <h1 class="text-3xl font-black text-gray-900 mb-2">Admin Portal</h1>
                <p class="text-gray-600">🚀 Revolutionary Tourism Management System</p>
            </div>

            <!-- Error Alert -->
            <?php if (!empty($error)) : ?>
                <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg reveal-delay-2">
                    <div class="flex items-center">
                        <i class="fas fa-exclamation-triangle text-red-500 mr-3"></i>
                        <span class="text-red-700"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="post" autocomplete="off" class="space-y-6 reveal-delay-2">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">

                <!-- Username Field -->
                <div>
                    <label for="username" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-user mr-2 text-green-600"></i>Username
                    </label>
                    <input type="text" 
                           id="username" 
                           name="username" 
                           class="smart-input w-full px-4 py-3 rounded-2xl text-gray-700 placeholder-gray-400" 
                           placeholder="Enter your username" 
                           required 
                           value="<?php echo htmlspecialchars($postedUsername, ENT_QUOTES, 'UTF-8'); ?>">
                </div>

                <!-- Password Field -->
                <div>
                    <label for="password" class="block text-sm font-semibold text-gray-700 mb-2">
                        <i class="fas fa-key mr-2 text-green-600"></i>Password
                    </label>
                    <div class="relative">
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="smart-input w-full px-4 py-3 pr-12 rounded-2xl text-gray-700 placeholder-gray-400" 
                               placeholder="Enter your password" 
                               required>
                        <button type="button" 
                                id="togglePassword" 
                                class="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-green-600 transition">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Login Button -->
                <button type="submit" 
                        name="login" 
                        value="1" 
                        class="cta-button w-full text-white py-4 rounded-2xl font-bold text-lg flex items-center justify-center">
                    <i class="fas fa-sign-in-alt mr-3"></i>
                    Sign In to Portal
                </button>
            </form>

            <!-- Links -->
            <div class="flex items-center justify-between mt-6 text-sm reveal-delay-3">
                <a href="forgot-password.php" class="text-gray-600 hover:text-green-600 transition flex items-center">
                    <i class="fas fa-question-circle mr-2"></i>Forgot password?
                </a>
                <a href="../index.php" class="text-gray-600 hover:text-green-600 transition flex items-center">
                    <i class="fas fa-arrow-left mr-2"></i>Back to site
                </a>
            </div>

            <!-- Footer -->
            <div class="text-center mt-8 pt-6 border-t border-gray-200 reveal-delay-3">
                <p class="text-xs text-gray-500">
                    &copy; <?php echo date('Y'); ?> RwandaGo & Safaris • Secure Admin Access
                </p>
            </div>
        </div>
    </div>

<script>
    // Password visibility toggle
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('togglePassword');
        const input = document.getElementById('password');
        
        if (toggle && input) {
            toggle.addEventListener('click', function() {
                const isPassword = input.getAttribute('type') === 'password';
                input.setAttribute('type', isPassword ? 'text' : 'password');
                this.innerHTML = isPassword ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            });
        }
        
        // Add focus effects
        const inputs = document.querySelectorAll('.smart-input');
        inputs.forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.classList.add('focused');
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.classList.remove('focused');
            });
        });
    });
</script>
</body>
</html>
