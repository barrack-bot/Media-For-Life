<?php include '../config.php'; ?>
<?php include '../email_config.php'; ?>
<?php include '../newsletter_template.php'; ?>
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/PHPMailer/src/Exception.php';
require '../vendor/PHPMailer/src/PHPMailer.php';
require '../vendor/PHPMailer/src/SMTP.php';

if (!isset($_SESSION['admin'])) {
    redirect('login');
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Handle test email
    if (isset($_GET['test']) && isset($_POST['test_email'])) {
        $test_email = sanitize($_POST['test_email']);

        $mail = new PHPMailer(true);
        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = $email_config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $email_config['username'];
            $mail->Password = $email_config['password'];
            $mail->SMTPSecure = $email_config['encryption'] === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = $email_config['port'];

            // Recipients
            $mail->setFrom($email_config['from_email'], $email_config['from_name']);
            $mail->addAddress($test_email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = 'Test Email from Media For Life';
            $mail->Body = generateNewsletterHTML('Test Email', 'This is a test email to verify SMTP configuration.');

            $mail->send();
            $message = "Test email sent successfully to $test_email. Check your inbox (and spam folder).";
        } catch (Exception $e) {
            $message = "Test email failed. Error: {$mail->ErrorInfo}";
        }
    } elseif (isset($_POST['subject']) && isset($_POST['message'])) {
        $subject = sanitize($_POST['subject']);
        $newsletter_message = sanitize($_POST['message']);

    // Get all active subscribers
    $result = $conn->query("SELECT email FROM subscribers WHERE is_active = TRUE");
    $recipients = [];
    while ($row = $result->fetch_assoc()) {
        $recipients[] = $row['email'];
    }

    $recipient_count = count($recipients);

    if ($recipient_count > 0) {
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host = $email_config['host'];
            $mail->SMTPAuth = true;
            $mail->Username = $email_config['username'];
            $mail->Password = $email_config['password'];
            $mail->SMTPSecure = $email_config['encryption'] === 'tls' ? PHPMailer::ENCRYPTION_STARTTLS : PHPMailer::ENCRYPTION_SMTPS;
            $mail->Port = $email_config['port'];

            // Recipients
            $mail->setFrom($email_config['from_email'], $email_config['from_name']);
            foreach ($recipients as $email) {
                $mail->addBCC($email); // Use BCC to protect privacy
            }

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = generateNewsletterHTML($subject, $newsletter_message);

            $mail->send();
            $sent_count = $recipient_count; // PHPMailer sends to all at once

            // Store newsletter
            $stmt = $conn->prepare("INSERT INTO newsletters (subject, message, recipient_count) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $subject, $newsletter_message, $recipient_count);
            $stmt->execute();
            $stmt->close();

            $message = "Newsletter sent successfully to $recipient_count subscribers. Check the subscriber's email inbox (and spam folder).";
            header("Location: send_newsletter.php?success=sent");
            exit();
        } catch (Exception $e) {
            $message = "Newsletter could not be sent. Error: {$mail->ErrorInfo}";
        }
    } else {
        $message = "No active subscribers found.";
    }
}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Send Newsletter - Media For Life Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="flex min-h-screen">
        <?php include 'sidebar.php'; ?>
        
        <!-- Main content wrapper with proper flex layout -->
        <div class="flex-1 lg:ml-64 relative w-full min-w-0">
            <?php include 'admin_header.php'; renderAdminHeader('Send Newsletter'); ?>
            <?php renderAdminBodyStart('from-blue-50 to-indigo-50'); ?>
            <!-- Success Message -->
            <?php if (isset($_GET['success'])): ?>
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-green-800">
                                Newsletter sent successfully!
                            </h3>
                            <p class="mt-2 text-sm text-green-700">Your newsletter has been sent to all active subscribers.</p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Header Card -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-xl shadow-lg p-6 mb-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold mb-2">📧 Send Newsletter</h1>
                        <p class="text-blue-100">Compose and send newsletters to your subscribers</p>
                    </div>
                    <div class="hidden md:block">
                        <svg class="w-16 h-16 text-white opacity-20" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                            <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Compose Newsletter -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b">
                            <h2 class="text-xl font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                Compose Newsletter
                            </h2>
                        </div>

                        <div class="p-6">
                            <?php if ($message): ?>
                                <div class="mb-6 p-4 rounded-lg <?php echo strpos($message, 'successfully') !== false ? 'bg-green-50 border border-green-200 text-green-800' : 'bg-red-50 border border-red-200 text-red-800'; ?>">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 mr-2 <?php echo strpos($message, 'successfully') !== false ? 'text-green-600' : 'text-red-600'; ?>" fill="currentColor" viewBox="0 0 20 20">
                                            <?php if (strpos($message, 'successfully') !== false): ?>
                                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                            <?php else: ?>
                                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                            <?php endif; ?>
                                        </svg>
                                        <?php echo $message; ?>
                                    </div>
                                </div>
                            <?php endif; ?>

                            <form action="" method="post" class="space-y-6">
                                <div>
                                    <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                                        </svg>
                                        Subject Line
                                    </label>
                                    <input type="text" id="subject" name="subject" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200"
                                           placeholder="Enter newsletter subject...">
                                </div>

                                <div>
                                    <label for="message" class="block text-sm font-semibold text-gray-700 mb-2 flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
                                        </svg>
                                        Newsletter Content
                                    </label>
                                    <textarea id="message" name="message" rows="12" required
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition duration-200 resize-vertical"
                                              placeholder="Write your newsletter message here...&#10;&#10;Tips:&#10;- Keep it engaging and personal&#10;- Include calls-to-action&#10;- Add relevant links&#10;- Keep paragraphs short"></textarea>
                                </div>

                                <div class="flex justify-end pt-4">
                                    <button type="submit" class="bg-gradient-to-r from-blue-600 to-purple-600 text-white px-8 py-3 rounded-lg hover:from-blue-700 hover:to-purple-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition duration-200 font-semibold shadow-lg flex items-center">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                        </svg>
                                        Send Newsletter
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    <!-- Test Email Card -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-6 py-4 border-b border-green-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Test Email
                            </h3>
                        </div>
                        <div class="p-6">
                            <p class="text-sm text-gray-600 mb-4">Send a test email to verify your newsletter looks good before sending to all subscribers.</p>
                            <form action="?test=1" method="post">
                                <div class="space-y-3">
                                    <input type="email" name="test_email" placeholder="your-email@example.com" required
                                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent text-sm">
                                    <button type="submit" class="w-full bg-gradient-to-r from-green-600 to-emerald-600 text-white py-2 px-4 rounded-lg hover:from-green-700 hover:to-emerald-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition duration-200 font-medium flex items-center justify-center">
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                        </svg>
                                        Send Test
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Stats Card -->
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                        <div class="bg-gradient-to-r from-purple-50 to-pink-50 px-6 py-4 border-b border-purple-200">
                            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                                <svg class="w-5 h-5 mr-2 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                Statistics
                            </h3>
                        </div>
                        <div class="p-6">
                            <?php
                            $total_subscribers = $conn->query("SELECT COUNT(*) as count FROM subscribers")->fetch_assoc()['count'];
                            $active_subscribers = $conn->query("SELECT COUNT(*) as count FROM subscribers WHERE is_active = TRUE")->fetch_assoc()['count'];
                            $total_newsletters = $conn->query("SELECT COUNT(*) as count FROM newsletters")->fetch_assoc()['count'];
                            ?>
                            <div class="space-y-4">
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Total Subscribers</span>
                                    <span class="font-semibold text-lg text-blue-600"><?php echo $total_subscribers; ?></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Active Subscribers</span>
                                    <span class="font-semibold text-lg text-green-600"><?php echo $active_subscribers; ?></span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-sm text-gray-600">Newsletters Sent</span>
                                    <span class="font-semibold text-lg text-purple-600"><?php echo $total_newsletters; ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Newsletter History -->
            <div class="mt-8">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-gradient-to-r from-indigo-50 to-blue-50 px-6 py-4 border-b border-indigo-200">
                        <h3 class="text-xl font-semibold text-gray-800 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Newsletter History
                        </h3>
                    </div>
                    <div class="p-6">
                        <?php
                        $newsletters = $conn->query("SELECT * FROM newsletters ORDER BY sent_at DESC LIMIT 5");
                        if ($newsletters->num_rows > 0) {
                            echo '<div class="space-y-4">';
                            while ($nl = $newsletters->fetch_assoc()) {
                                echo '<div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition duration-200">';
                                echo '<div class="flex justify-between items-start mb-2">';
                                echo '<div class="flex-1">';
                                echo '<h4 class="font-semibold text-gray-900 mb-1">' . htmlspecialchars($nl['subject']) . '</h4>';
                                echo '<div class="flex items-center text-sm text-gray-600 space-x-4">';
                                echo '<span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/></svg>' . $nl['recipient_count'] . ' recipients</span>';
                                echo '<span class="flex items-center"><svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>' . date('M j, Y \a\t g:i A', strtotime($nl['sent_at'])) . '</span>';
                                echo '</div>';
                                echo '</div>';
                                echo '<div class="flex justify-end">';
                                echo '<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">';
                                echo '<svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>';
                                echo 'Sent';
                                echo '</span>';
                                echo '</div>';
                                echo '</div>';
                                echo '<div class="bg-gray-50 rounded-lg p-3 mt-3">';
                                echo '<p class="text-gray-700 text-sm leading-relaxed">' . nl2br(htmlspecialchars(substr($nl['message'], 0, 150))) . (strlen($nl['message']) > 150 ? '...' : '') . '</p>';
                                echo '</div>';
                                echo '</div>';
                            }
                            echo '</div>';
                        } else {
                            echo '<div class="text-center py-12">';
                            echo '<svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">';
                            echo '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m8-5v2m0 0v2m0-2h2m-2 0h-2"/>';
                            echo '</svg>';
                            echo '<h3 class="text-lg font-medium text-gray-900 mb-2">No newsletters sent yet</h3>';
                            echo '<p class="text-gray-500">Your sent newsletters will appear here.</p>';
                            echo '</div>';
                        }
                        ?>
                    </div>
                </div>
            </div>
            </div>
        <?php renderAdminBodyEnd(); ?>
        </div>
    </div>
</body>
</html>