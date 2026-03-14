<?php
function generateNewsletterHTML($subject, $content) {
    $html = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>' . htmlspecialchars($subject) . '</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f8f9fa;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            color: white;
        }
        .logo {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 10px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .tagline {
            font-size: 16px;
            opacity: 0.9;
            margin: 0;
        }
        .content {
            padding: 40px 30px;
        }
        .main-content {
            background: linear-gradient(135deg, #f8f9ff 0%, #e8f2ff 100%);
            border-radius: 8px;
            padding: 30px;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border: 1px solid #e1e8ed;
        }
        .newsletter-content {
            font-size: 16px;
            line-height: 1.8;
            color: #555;
            white-space: pre-line;
        }
        .social-links {
            text-align: center;
            margin: 30px 0;
            padding: 20px 0;
            border-top: 1px solid #eee;
            border-bottom: 1px solid #eee;
        }
        .social-links a {
            display: inline-block;
            margin: 0 10px;
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }
        .footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            color: #666;
            font-size: 14px;
        }
        .footer p {
            margin: 5px 0;
        }
        .unsubscribe {
            color: #999;
            font-size: 12px;
            margin-top: 20px;
        }
        .unsubscribe a {
            color: #667eea;
            text-decoration: underline;
        }
        @media only screen and (max-width: 600px) {
            .container {
                width: 100% !important;
            }
            .header, .content, .footer {
                padding-left: 20px !important;
                padding-right: 20px !important;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">Media For Life</div>
            <p class="tagline">Spreading the word of God through digital media</p>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="main-content">
                <h1 style="color: #333; margin-top: 0; font-size: 24px; font-weight: bold;">' . htmlspecialchars($subject) . '</h1>
                <div class="newsletter-content">
                    ' . nl2br(htmlspecialchars($content)) . '
                </div>
            </div>

            <!-- Social Media Links -->
            <div class="social-links">
                <p style="margin: 0 0 15px 0; font-weight: bold; color: #333;">Follow Us</p>
                <a href="https://youtube.com/@mediaforlife1?si=d6rD3n6nTHMp302u">YouTube</a> |
                <a href="https://www.facebook.com/share/1CN4C1dYNv/">Facebook</a> |
                <a href="https://www.instagram.com/mediaforlifetv?igsh=dmEwaW1haHlya201&utm_source=ig_contact_invite">Instagram</a> |
                <a href="https://www.tiktok.com/@mediaforlifetv?_r=1&_t=ZM-91wTWGQhjVw">TikTok</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p><strong>Media For Life</strong></p>
            <p>Spreading the word of God through digital media</p>
            <p>Join our community for inspiring podcasts, videos, and articles</p>
            <p>Nairobi-Nakuru, Kenya</p>
            <p>+254 710234097, +254 701062623</p>
            <p>Email: mediaforlife695@gmail.com</p>
            <div class="unsubscribe">
                <p>You received this newsletter because you subscribed to our mailing list.</p>
                <p>If you no longer wish to receive these emails, you can <a href="#">unsubscribe here</a>.</p>
            </div>
        </div>
    </div>
</body>
</html>';

    return $html;
}
?>