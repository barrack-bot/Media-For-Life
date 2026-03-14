<?php include '../config.php'; ?>
<?php include '../email_config.php'; ?>
<?php include '../includes/activities.php'; ?>
<?php
// Check if already logged in as admin
if (isset($_SESSION['admin'])) {
    redirect('dashboard.php');
}

// Check if already logged in as public user
if (isset($_SESSION['public_user_id'])) {
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '../public/blog.php';
    redirect($redirect);
}

$mode = isset($_GET['mode']) ? $_GET['mode'] : 'login'; // login or register

// Handle success messages from URL parameters
if (isset($_GET['message'])) {
    if ($_GET['message'] == 'registration_success') {
        $success = 'Registration successful! You can now log in.';
    }
}

// Initialize form data variables for repopulation
$form_data = [
    'full_name' => '',
    'username' => '',
    'email' => '',
    'password' => '',
    'confirm_password' => ''
];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Capture form data for repopulation on error
    $form_data['full_name'] = isset($_POST['full_name']) ? sanitize($_POST['full_name']) : '';
    $form_data['username'] = isset($_POST['username']) ? sanitize($_POST['username']) : '';
    $form_data['email'] = isset($_POST['email']) ? sanitize($_POST['email']) : '';
    $form_data['password'] = isset($_POST['password']) ? $_POST['password'] : '';
    $form_data['confirm_password'] = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if ($mode === 'register') {
        // Handle registration
        $full_name = $form_data['full_name'];
        $username = $form_data['username'];
        $email = $form_data['email'];
        $password = $form_data['password'];
        $confirm_password = $form_data['confirm_password'];

        // Validation
        if (empty($full_name) || empty($username) || empty($email) || empty($password)) {
            $error = 'All fields are required.';
        } elseif ($password !== $confirm_password) {
            $error = 'Passwords do not match.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email format.';
        } else {
            // Check if email already exists (across ALL roles, not just public_user)
            $email_check = $conn->prepare("SELECT id FROM users WHERE email = ?");
            $email_check->bind_param("s", $email);
            $email_check->execute();
            $email_result = $email_check->get_result();

            if ($email_result->num_rows > 0) {
                $error = 'An account with this email already exists.';
            } else {
                // Hash password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                try {
                    // Insert new user
                    $insert_stmt = $conn->prepare("INSERT INTO users (username, email, password, full_name, role) VALUES (?, ?, ?, ?, 'public_user')");
                    $insert_stmt->bind_param("ssss", $username, $email, $hashed_password, $full_name);
                    $insert_stmt->execute();
                    
                    // Redirect to login mode after successful registration
                    redirect('login.php?mode=login&message=registration_success');
                } catch (mysqli_sql_exception $e) {
                    // Log the error for debugging
                    error_log("Registration error: " . $e->getMessage());
                    $error = 'Registration failed. Please try again.';
                }
            }
        }
    } elseif (isset($_POST['forgot_password'])) {
        // Handle forgot password
        $reset_email = sanitize($_POST['reset_email']);

        // Check if email exists
        $stmt = $conn->prepare("SELECT id, username FROM users WHERE email = ? AND is_active = 1");
        $stmt->bind_param("s", $reset_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();

            // Generate temporary password
            $temp_password = bin2hex(random_bytes(8));
            $hashed_temp = password_hash($temp_password, PASSWORD_DEFAULT);

            // Update user password
            $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
            $update_stmt->bind_param("si", $hashed_temp, $user['id']);
            $update_stmt->execute();

            // Send email using PHPMailer
            require '../vendor/PHPMailer/src/Exception.php';
            require '../vendor/PHPMailer/src/PHPMailer.php';
            require '../vendor/PHPMailer/src/SMTP.php';

            $mail = new PHPMailer\PHPMailer\PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = $email_config['host'];
                $mail->SMTPAuth = true;
                $mail->Username = $email_config['username'];
                $mail->Password = $email_config['password'];
                $mail->SMTPSecure = $email_config['encryption'];
                $mail->Port = $email_config['port'];

                $mail->setFrom($email_config['from_email'], $email_config['from_name']);
                $mail->addAddress($reset_email);

                $mail->isHTML(true);
                $mail->Subject = 'Password Reset - Media For Life';
                $mail->Body = "Your password has been reset. Your new temporary password is: <strong>$temp_password</strong><br><br>Please log in and change your password immediately.";

                $mail->send();
                $success = 'A temporary password has been sent to your email.';
            } catch (Exception $e) {
                $error = 'Failed to send email. Please try again.';
            }
        } else {
            // Don't reveal if email exists or not for security
            $success = 'If an account with that email exists, a password reset has been sent.';
        }
    } else {
        // Handle login
        $username = $form_data['username'];
        $password = $form_data['password'];

        // Check all users
        $stmt = $conn->prepare("SELECT id, username, email, password, full_name, role FROM users WHERE (username = ? OR email = ?) AND is_active = 1");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                // Login successful
                if ($user['role'] === 'admin' || $user['role'] === 'editor') {
                    $_SESSION['admin'] = true;
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['username'] = $user['username'];
                    $_SESSION['role'] = $user['role'];
                    logAdminLogin($conn, $user['id'], $username);
                    redirect('dashboard.php');
                } else {
                    // Public user
                    $_SESSION['public_user_id'] = $user['id'];
                    $_SESSION['public_username'] = $user['username'];
                    $_SESSION['public_full_name'] = $user['full_name'];

                    // Update last login
                    $update_stmt = $conn->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
                    $update_stmt->bind_param("i", $user['id']);
                    $update_stmt->execute();

                    // Redirect to home page or previous page
                    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : '../public/index.php';
                    redirect($redirect);
                }
            } else {
                $error = "Invalid credentials";
            }
        } else {
            $error = "Invalid credentials";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-900 via-purple-900 to-indigo-900 min-h-screen flex items-center justify-center p-4">
    <div class="max-w-md w-full">
        <!-- Logo/Brand Section -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-white bg-opacity-10 rounded-full mb-4">
                <?php if (get_setting('header_logo')): ?>
                    <img src="../<?php echo htmlspecialchars(get_setting('header_logo')); ?>" alt="Logo" class="w-12 h-12 object-contain">
                <?php else: ?>
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M18 3a1 1 0 00-1.196-.98l-10 2A1 1 0 006 5v9.114A4.369 4.369 0 005 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V7.82l8-1.6v5.894A4.37 4.37 0 0015 14c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2V3z"></path>
                    </svg>
                <?php endif; ?>
            </div>
            <h1 class="text-3xl font-bold text-white mb-2"><?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?></h1>
            <p class="text-blue-200">Login to your account</p>
        </div>

        <!-- Login Form -->
        <div class="bg-white bg-opacity-10 backdrop-blur-lg rounded-2xl p-8 shadow-2xl border border-white border-opacity-20">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-white"><?php echo $mode === 'register' ? 'Create Account' : 'Welcome Back'; ?></h2>
                <p class="text-blue-200 mt-2"><?php echo $mode === 'register' ? 'Join ' . htmlspecialchars(get_setting('site_title', 'Media For Life')) : 'Sign in to your account'; ?></p>
                <div class="flex justify-center space-x-4 mt-4">
                    <button onclick="switchMode('login')" class="px-4 py-2 text-sm font-medium <?php echo $mode === 'login' ? 'bg-blue-600 text-white' : 'text-blue-200 hover:text-white'; ?> rounded-lg transition duration-200">Sign In</button>
                    <button onclick="switchMode('register')" class="px-4 py-2 text-sm font-medium <?php echo $mode === 'register' ? 'bg-blue-600 text-white' : 'text-blue-200 hover:text-white'; ?> rounded-lg transition duration-200">Register</button>
                </div>
            </div>

            <?php if (isset($error)): ?>
                <div class="bg-red-500 bg-opacity-10 border border-red-500 border-opacity-20 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-red-300 text-sm"><?php echo $error; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($success)): ?>
                <div class="bg-green-500 bg-opacity-10 border border-green-500 border-opacity-20 rounded-lg p-4 mb-6">
                    <div class="flex items-center">
                        <svg class="w-5 h-5 text-green-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <p class="text-green-300 text-sm"><?php echo $success; ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <form action="" method="post" class="space-y-6">
                <?php if ($mode === 'register'): ?>
                    <div>
                        <label for="full_name" class="block text-sm font-medium text-white mb-2">Full Name</label>
                        <div class="relative">
                            <input type="text" id="full_name" name="full_name" required
                                   class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm"
                                   placeholder="Enter your full name" value="<?php echo htmlspecialchars($form_data['full_name']); ?>">
                            <svg class="w-5 h-5 text-blue-300 absolute right-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="username" class="block text-sm font-medium text-white mb-2">Username</label>
                        <div class="relative">
                            <input type="text" id="username" name="username" required
                                   class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm"
                                   placeholder="Choose a username" value="<?php echo htmlspecialchars($form_data['username']); ?>">
                            <svg class="w-5 h-5 text-blue-300 absolute right-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-white mb-2">Email</label>
                        <div class="relative">
                            <input type="email" id="email" name="email" required
                                   class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm"
                                   placeholder="Enter your email" value="<?php echo htmlspecialchars($form_data['email']); ?>">
                            <svg class="w-5 h-5 text-blue-300 absolute right-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-white mb-2">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                 class="w-full px-4 py-3 pr-12 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm"
                                 placeholder="Create a password">
                            <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-3.5 text-blue-300 hover:text-blue-100 transition duration-200">
                                <svg id="password-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="confirm_password" class="block text-sm font-medium text-white mb-2">Confirm Password</label>
                        <div class="relative">
                            <input type="password" id="confirm_password" name="confirm_password" required
                                 class="w-full px-4 py-3 pr-12 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm"
                                 placeholder="Confirm your password">
                            <button type="button" onclick="togglePassword('confirm_password')" class="absolute right-3 top-3.5 text-blue-300 hover:text-blue-100 transition duration-200">
                                <svg id="confirm_password-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-green-600 to-blue-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-green-700 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:ring-offset-transparent transition duration-200 transform hover:scale-105 shadow-lg">
                        Create Account
                    </button>
                <?php else: ?>
                    <div>
                        <label for="username" class="block text-sm font-medium text-white mb-2">Username or Email</label>
                        <div class="relative">
                            <input type="text" id="username" name="username" required
                                    class="w-full px-4 py-3 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm"
                                    placeholder="Enter your username or email" value="<?php echo htmlspecialchars($form_data['username']); ?>">
                            <svg class="w-5 h-5 text-blue-300 absolute right-3 top-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-white mb-2">Password</label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                 class="w-full px-4 py-3 pr-12 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent backdrop-blur-sm"
                                 placeholder="Enter your password">
                            <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-3.5 text-blue-300 hover:text-blue-100 transition duration-200">
                                <svg id="password-eye" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 text-white py-3 px-4 rounded-lg font-semibold hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-transparent transition duration-200 transform hover:scale-105 shadow-lg">
                        Sign In
                    </button>

                    <div class="text-center mt-4">
                        <a href="#" onclick="showForgotPassword()" class="text-blue-200 hover:text-white text-sm transition duration-200">Forgot Password?</a>
                    </div>
                <?php endif; ?>
            </form>

        </div>

        <!-- Forgot Password Modal -->
        <div id="forgotPasswordModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden z-50">
            <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Reset Password</h3>
                    <p class="text-sm text-gray-600 mb-4">Enter your email address and we'll send you a link to reset your password.</p>
                    <form action="" method="post">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                            <input type="email" name="reset_email" required class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div class="flex justify-end space-x-3">
                            <button type="button" onclick="closeForgotPassword()" class="px-4 py-2 bg-gray-300 text-gray-800 rounded-md hover:bg-gray-400">Cancel</button>
                            <button type="submit" name="forgot_password" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Send Reset Link</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
            <p class="text-blue-200 text-sm">
                &copy; 2023 <?php echo htmlspecialchars(get_setting('site_title', 'Media For Life')); ?>. All rights reserved.
            </p>
        </div>
    </div>

    <script>
        function switchMode(mode) {
            const url = new URL(window.location);
            url.searchParams.set('mode', mode);
            window.location.href = url.toString();
        }

        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eyeIcon = document.getElementById(fieldId + '-eye');

            if (field.type === 'password') {
                field.type = 'text';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L21 21"></path>';
            } else {
                field.type = 'password';
                eyeIcon.innerHTML = '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>';
            }
        }

        function showForgotPassword() {
            document.getElementById('forgotPasswordModal').classList.remove('hidden');
        }

        function closeForgotPassword() {
            document.getElementById('forgotPasswordModal').classList.add('hidden');
        }
    </script>
</body>
</html>