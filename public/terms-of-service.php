<?php include '../config.php'; ?>

<?php
// Check maintenance mode
if (get_setting('maintenance_mode') == '1') {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>' . htmlspecialchars(get_setting('site_title', 'Site Maintenance')) . '</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 flex items-center justify-center min-h-screen">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-gray-900 mb-4">Under Maintenance</h1>
            <p class="text-gray-600 mb-8">We are currently performing maintenance. Please check back soon.</p>
            <a href="mailto:' . htmlspecialchars(get_setting('contact_email')) . '" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">Contact Us</a>
        </div>
    </body>
    </html>';
    exit;
}
?>

<?php include '../includes/activities.php'; ?>
<?php include 'header.php'; ?>

<!-- Breadcrumb Navigation -->
<nav class="bg-gray-50 py-3">
    <div class="max-w-7xl mx-auto px-4">
        <ol class="flex items-center space-x-2 text-sm text-gray-600">
            <li><a href="index.php" class="hover:text-blue-600">Home</a></li>
            <li><svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
            <li class="text-gray-900 font-medium">Terms of Service</li>
        </ol>
    </div>
</nav>

<!-- Hero Section -->
<section class="bg-gradient-to-br from-indigo-600 via-blue-700 to-purple-800 text-white py-20 relative overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-10"></div>
    <div class="absolute -top-40 -right-40 w-80 h-80 bg-white opacity-5 rounded-full"></div>
    <div class="absolute -bottom-40 -left-40 w-80 h-80 bg-white opacity-5 rounded-full"></div>
    <div class="relative max-w-7xl mx-auto px-4 text-center">
        <div class="inline-flex items-center bg-white/10 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
            </svg>
            <span class="text-sm font-medium">Legal Document</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-bold mb-4">Terms of Service</h1>
        <p class="text-xl md:text-2xl mb-8 text-blue-100">Please read these terms carefully before using our services.</p>
        <div class="flex items-center justify-center space-x-4 text-sm text-blue-100">
            <span>Last updated: <?php echo date('F j, Y'); ?></span>
            <span>•</span>
            <span>Effective immediately</span>
        </div>
    </div>
</section>

<!-- Table of Contents & Content -->
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Table of Contents - Desktop -->
            <div class="lg:w-1/4">
                <div class="sticky top-24">
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-100">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                            </svg>
                            Table of Contents
                        </h3>
                        <nav class="space-y-2">
                            <a href="#acceptance-terms" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">1. Acceptance of Terms</a>
                            <a href="#description-service" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">2. Description of Service</a>
                            <a href="#user-accounts" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">3. User Accounts</a>
                            <a href="#acceptable-use" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">4. Acceptable Use Policy</a>
                            <a href="#content-ownership" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">5. Content Ownership and Copyright</a>
                            <a href="#user-content" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">6. User-Generated Content</a>
                            <a href="#privacy-policy" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">7. Privacy Policy</a>
                            <a href="#termination" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">8. Termination</a>
                            <a href="#disclaimer-warranties" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">9. Disclaimer of Warranties</a>
                            <a href="#limitation-liability" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">10. Limitation of Liability</a>
                            <a href="#indemnification" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">11. Indemnification</a>
                            <a href="#governing-law" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">12. Governing Law</a>
                            <a href="#changes-terms" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">13. Changes to Terms</a>
                            <a href="#contact-information" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">14. Contact Information</a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                    <div class="prose prose-lg max-w-none">

                <h2 id="acceptance-terms" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    1. Acceptance of Terms
                </h2>
                <p class="text-gray-700 mb-6">
                    By accessing and using Media For Life ("we," "our," or "us"), you accept and agree to be bound by the terms and provision of this agreement. If you do not agree to abide by the above, please do not use this service.
                </p>

                <h2 id="description-service" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                    </svg>
                    2. Description of Service
                </h2>
                <p class="text-gray-700 mb-6">
                    Media For Life is a Christian media platform that provides podcasts, videos, articles, and other content designed to spread the word of God and inspire spiritual growth. Our services include but are not limited to:
                </p>
                <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                    <li>Streaming audio and video content</li>
                    <li>Blog articles and devotionals</li>
                    <li>Newsletter subscriptions</li>
                    <li>Community interaction features</li>
                    <li>Contact and support services</li>
                </ul>

                <h2 id="user-accounts" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    3. User Accounts
                </h2>
                <p class="text-gray-700 mb-4">To access certain features of our service, you may be required to create an account. You agree to:</p>
                <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                    <li>Provide accurate and complete information</li>
                    <li>Maintain the security of your password</li>
                    <li>Accept responsibility for all activities under your account</li>
                    <li>Notify us immediately of any unauthorized use</li>
                </ul>

                <h2 id="acceptable-use" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    4. Acceptable Use Policy
                </h2>
                <p class="text-gray-700 mb-4">You agree not to use our service to:</p>
                <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                    <li>Violate any applicable laws or regulations</li>
                    <li>Infringe on intellectual property rights</li>
                    <li>Post harmful, offensive, or inappropriate content</li>
                    <li>Attempt to gain unauthorized access to our systems</li>
                    <li>Distribute malware or engage in hacking activities</li>
                    <li>Harass, abuse, or harm others</li>
                </ul>

                <h2 id="content-ownership" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                    </svg>
                    5. Content Ownership and Copyright
                </h2>
                <p class="text-gray-700 mb-6">
                    All content on Media For Life, including but not limited to text, graphics, logos, images, audio clips, and software, is owned by or licensed to us and is protected by copyright and other intellectual property laws. You may not reproduce, distribute, or create derivative works without our express written permission.
                </p>

                <h2 id="user-content" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4V2a1 1 0 011-1h8a1 1 0 011 1v2m-9 0h10m-9 0V1m10 3V1m0 3l1 1v16a2 2 0 01-2 2H6a2 2 0 01-2-2V5l1-1z"></path>
                    </svg>
                    6. User-Generated Content
                </h2>
                <p class="text-gray-700 mb-4">By posting content on our platform, you grant us a non-exclusive, royalty-free license to use, modify, and distribute your content in connection with our services. You represent that you own or have permission to use any content you post.</p>

                <h2 id="privacy-policy" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    7. Privacy Policy
                </h2>
                <p class="text-gray-700 mb-6">
                    Your privacy is important to us. Please review our Privacy Policy, which also governs your use of our service, to understand our practices regarding the collection and use of your personal information.
                </p>

                <h2 id="termination" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    8. Termination
                </h2>
                <p class="text-gray-700 mb-6">
                    We may terminate or suspend your account and access to our service immediately, without prior notice or liability, for any reason, including breach of these Terms of Service. Upon termination, your right to use our service will cease immediately.
                </p>

                <h2 id="disclaimer-warranties" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    9. Disclaimer of Warranties
                </h2>
                <p class="text-gray-700 mb-6">
                    Our service is provided on an "as is" and "as available" basis. We make no warranties, expressed or implied, regarding the reliability, accuracy, or availability of our service. We do not warrant that our service will be uninterrupted or error-free.
                </p>

                <h2 id="limitation-liability" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                    </svg>
                    10. Limitation of Liability
                </h2>
                <p class="text-gray-700 mb-6">
                    In no event shall Media For Life be liable for any indirect, incidental, special, or consequential damages arising out of or in connection with your use of our service, even if we have been advised of the possibility of such damages.
                </p>

                <h2 id="indemnification" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    11. Indemnification
                </h2>
                <p class="text-gray-700 mb-6">
                    You agree to indemnify and hold harmless Media For Life and its affiliates from any claims, losses, liability, damages, and expenses arising from your use of our service or violation of these terms.
                </p>

                <h2 id="governing-law" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064"></path>
                    </svg>
                    12. Governing Law
                </h2>
                <p class="text-gray-700 mb-6">
                    These Terms of Service shall be governed by and construed in accordance with the laws of Kenya, without regard to its conflict of law provisions.
                </p>

                <h2 id="changes-terms" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    13. Changes to Terms
                </h2>
                <p class="text-gray-700 mb-6">
                    We reserve the right to modify these Terms of Service at any time. We will notify users of any changes by posting the updated terms on this page. Your continued use of our service after such modifications constitutes acceptance of the updated terms.
                </p>

                <h2 id="contact-information" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    14. Contact Information
                </h2>
                <p class="text-gray-700 mb-6">
                    If you have any questions about these Terms of Service, please contact us using any of the methods below:
                </p>
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 p-6 rounded-xl border border-blue-100">
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">Email Us</h3>
                                <p class="text-gray-600 mb-2">Send us an email and we'll respond within 24 hours</p>
                                <a href="mailto:<?php echo htmlspecialchars(get_setting('contact_email', 'mediaforlife695@gmail.com')); ?>" class="text-blue-600 hover:text-blue-800 font-medium">
                                    <?php echo htmlspecialchars(get_setting('contact_email', 'mediaforlife695@gmail.com')); ?>
                                </a>
                            </div>
                        </div>
                        <div class="flex items-start space-x-4">
                            <div class="flex-shrink-0 w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-lg font-semibold text-gray-900 mb-1">Visit Us</h3>
                                <p class="text-gray-600 mb-2">Our physical address for correspondence</p>
                                <p class="text-gray-700 font-medium"><?php echo htmlspecialchars(get_setting('contact_address', 'Huku House, Nairobi, Kenya')); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Back to Top Button -->
<button id="back-to-top" class="fixed bottom-8 right-8 bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full shadow-lg transition-all duration-300 opacity-0 invisible z-50" style="display: none;">
    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
    </svg>
</button>

<!-- Reading Progress Bar -->
<div id="reading-progress" class="fixed top-0 left-0 w-full h-1 bg-blue-600 z-50" style="transform: scaleX(0); transform-origin: left;"></div>

<script>
// Smooth scrolling for TOC links
document.querySelectorAll('.toc-link').forEach(link => {
    link.addEventListener('click', function(e) {
        e.preventDefault();
        const targetId = this.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        if (targetElement) {
            const headerOffset = 100;
            const elementPosition = targetElement.offsetTop;
            const offsetPosition = elementPosition - headerOffset;

            window.scrollTo({
                top: offsetPosition,
                behavior: 'smooth'
            });
        }
    });
});

// Active TOC highlighting
function updateActiveTOC() {
    const sections = document.querySelectorAll('h2[id]');
    const tocLinks = document.querySelectorAll('.toc-link');
    let currentSection = '';

    sections.forEach(section => {
        const sectionTop = section.offsetTop - 150;
        if (window.pageYOffset >= sectionTop) {
            currentSection = section.getAttribute('id');
        }
    });

    tocLinks.forEach(link => {
        link.classList.remove('bg-blue-100', 'text-blue-700', 'font-medium');
        link.classList.add('text-gray-600');
        if (link.getAttribute('href') === '#' + currentSection) {
            link.classList.add('bg-blue-100', 'text-blue-700', 'font-medium');
            link.classList.remove('text-gray-600');
        }
    });
}

// Reading progress bar
function updateReadingProgress() {
    const scrollTop = window.pageYOffset;
    const docHeight = document.documentElement.scrollHeight - window.innerHeight;
    const scrollPercent = scrollTop / docHeight;
    document.getElementById('reading-progress').style.transform = `scaleX(${scrollPercent})`;
}

// Back to top button visibility
function toggleBackToTopButton() {
    const button = document.getElementById('back-to-top');
    if (window.pageYOffset > 300) {
        button.style.display = 'block';
        setTimeout(() => {
            button.classList.remove('opacity-0', 'invisible');
            button.classList.add('opacity-100', 'visible');
        }, 10);
    } else {
        button.classList.remove('opacity-100', 'visible');
        button.classList.add('opacity-0', 'invisible');
        setTimeout(() => {
            button.style.display = 'none';
        }, 300);
    }
}

// Back to top functionality
document.getElementById('back-to-top').addEventListener('click', function() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
});

// Event listeners
window.addEventListener('scroll', function() {
    updateActiveTOC();
    updateReadingProgress();
    toggleBackToTopButton();
});

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateActiveTOC();
    updateReadingProgress();
    toggleBackToTopButton();
});
</script>

<style>
/* Print styles */
@media print {
    .toc-link, #back-to-top, #reading-progress, nav, footer {
        display: none !important;
    }
    .bg-gradient-to-br {
        background: #1e40af !important;
        color: white !important;
    }
    .rounded-xl {
        border-radius: 8px !important;
    }
    .shadow-lg {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1) !important;
    }
}

/* Smooth scrolling for all anchor links */
html {
    scroll-behavior: smooth;
}
</style>

<?php include 'footer.php'; ?>