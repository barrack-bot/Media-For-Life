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
            <li class="text-gray-900 font-medium">Privacy Policy</li>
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
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
            <span class="text-sm font-medium">Legal Document</span>
        </div>
        <h1 class="text-5xl md:text-6xl font-bold mb-4">Privacy Policy</h1>
        <p class="text-xl md:text-2xl mb-8 text-blue-100">Your privacy is important to us. Learn how we collect, use, and protect your information.</p>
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
                            <a href="#introduction" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">1. Introduction</a>
                            <a href="#information-collect" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">2. Information We Collect</a>
                            <a href="#how-we-use" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">3. How We Use Your Information</a>
                            <a href="#information-sharing" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">4. Information Sharing and Disclosure</a>
                            <a href="#cookies-tracking" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">5. Cookies and Tracking Technologies</a>
                            <a href="#data-security" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">6. Data Security</a>
                            <a href="#your-rights" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">7. Your Rights</a>
                            <a href="#children-privacy" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">8. Children's Privacy</a>
                            <a href="#changes-policy" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">9. Changes to This Privacy Policy</a>
                            <a href="#contact-us" class="block text-sm text-gray-600 hover:text-blue-600 hover:bg-blue-50 px-3 py-2 rounded-md transition duration-200 toc-link">10. Contact Us</a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="lg:w-3/4">
                <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-100">
                    <div class="prose prose-lg max-w-none">

                <h2 id="introduction" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    1. Introduction
                </h2>
                <p class="text-gray-700 mb-6">
                    Welcome to Media For Life ("we," "our," or "us"). We are committed to protecting your privacy and ensuring the security of your personal information. This Privacy Policy explains how we collect, use, disclose, and safeguard your information when you visit our website and use our services.
                </p>

                <h2 id="information-collect" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    2. Information We Collect
                </h2>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Personal Information</h3>
                <p class="text-gray-700 mb-4">We may collect personal information that you provide directly to us, including:</p>
                <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                    <li>Name and contact information (email address, phone number)</li>
                    <li>Account credentials (username, password)</li>
                    <li>Newsletter subscription preferences</li>
                    <li>Messages sent through our contact forms</li>
                    <li>Payment information (if applicable for donations or purchases)</li>
                </ul>

                <h3 class="text-xl font-semibold text-gray-900 mb-3">Automatically Collected Information</h3>
                <p class="text-gray-700 mb-4">When you visit our website, we automatically collect certain information:</p>
                <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                    <li>IP address and location information</li>
                    <li>Browser type and version</li>
                    <li>Device information</li>
                    <li>Pages visited and time spent on our site</li>
                    <li>Referral sources</li>
                </ul>

                <h2 id="how-we-use" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    3. How We Use Your Information
                </h2>
                <p class="text-gray-700 mb-4">We use the information we collect for various purposes:</p>
                <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                    <li>To provide and maintain our services</li>
                    <li>To send newsletters and updates (with your consent)</li>
                    <li>To respond to your inquiries and support requests</li>
                    <li>To improve our website and services</li>
                    <li>To comply with legal obligations</li>
                    <li>To prevent fraud and ensure security</li>
                </ul>

                <h2 id="information-sharing" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path>
                    </svg>
                    4. Information Sharing and Disclosure
                </h2>
                <p class="text-gray-700 mb-6">
                    We do not sell, trade, or rent your personal information to third parties. We may share your information only in the following circumstances:
                </p>
                <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                    <li>With your explicit consent</li>
                    <li>To comply with legal requirements</li>
                    <li>To protect our rights and safety</li>
                    <li>With trusted service providers who assist our operations (under strict confidentiality agreements)</li>
                </ul>

                <h2 id="cookies-tracking" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0-9v9m0 9c-1.657 0-3-4.03-3-9s1.343-9 3-9m0 18c1.657 0 3-4.03 3-9s-1.343-9-3-9"></path>
                    </svg>
                    5. Cookies and Tracking Technologies
                </h2>
                <p class="text-gray-700 mb-6">
                    We use cookies and similar technologies to enhance your browsing experience, analyze site traffic, and personalize content. You can control cookie settings through your browser preferences. For more details, please see our Cookie Policy.
                </p>

                <h2 id="data-security" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    6. Data Security
                </h2>
                <p class="text-gray-700 mb-6">
                    We implement appropriate technical and organizational measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction. However, no method of transmission over the internet is 100% secure.
                </p>

                <h2 id="your-rights" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    7. Your Rights
                </h2>
                <p class="text-gray-700 mb-4">You have the right to:</p>
                <ul class="list-disc list-inside text-gray-700 mb-6 space-y-2">
                    <li>Access the personal information we hold about you</li>
                    <li>Correct inaccurate or incomplete information</li>
                    <li>Request deletion of your personal information</li>
                    <li>Object to or restrict certain processing activities</li>
                    <li>Data portability</li>
                    <li>Withdraw consent where applicable</li>
                </ul>

                <h2 id="children-privacy" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    8. Children's Privacy
                </h2>
                <p class="text-gray-700 mb-6">
                    Our services are not intended for children under 13 years of age. We do not knowingly collect personal information from children under 13. If we become aware that we have collected such information, we will take steps to delete it.
                </p>

                <h2 id="changes-policy" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    9. Changes to This Privacy Policy
                </h2>
                <p class="text-gray-700 mb-6">
                    We may update this Privacy Policy from time to time. We will notify you of any changes by posting the new Privacy Policy on this page and updating the "Last updated" date.
                </p>

                <h2 id="contact-us" class="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                    <svg class="w-6 h-6 mr-3 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    10. Contact Us
                </h2>
                <p class="text-gray-700 mb-6">
                    If you have any questions about this Privacy Policy or our privacy practices, please contact us using any of the methods below:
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