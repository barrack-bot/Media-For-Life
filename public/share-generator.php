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

<?php include 'header.php'; ?>

<!-- Hero Section -->
<section class="bg-gradient-to-r from-purple-600 to-pink-700 text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">Social Media Card Generator</h1>
        <p class="text-xl mb-4">Create optimized share images for all major social media platforms</p>
        <p class="text-purple-100">Generate professional-looking cards for Facebook, Twitter, Instagram, LinkedIn, Pinterest, and TikTok</p>
    </div>
</section>

<!-- Main Content -->
<section class="py-16 bg-gradient-to-br from-gray-50 via-white to-purple-50">
    <div class="max-w-6xl mx-auto px-4">
        <!-- Generator Form -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Create Your Share Card</h2>

            <form id="generatorForm" class="space-y-6">
                <!-- Blog Post Selection -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Select Blog Post (Optional)</label>
                    <select id="postSelect" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition">
                        <option value="">-- Select a blog post to auto-fill --</option>
                        <?php
                        $result = $conn->query("SELECT id, title FROM posts ORDER BY created_at DESC LIMIT 20");
                        while ($row = $result->fetch_assoc()) {
                            echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['title']) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <!-- Title Input -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Title *</label>
                    <input type="text" id="title" name="title" placeholder="Enter your title" maxlength="100" required
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition">
                    <p class="text-sm text-gray-500 mt-1">Keep it under 100 characters for best results</p>
                </div>

                <!-- Excerpt Input -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Excerpt / Description</label>
                    <textarea id="excerpt" name="excerpt" placeholder="Enter a brief excerpt or description" maxlength="300" rows="4"
                              class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition resize-none"></textarea>
                    <p class="text-sm text-gray-500 mt-1">Keep it under 300 characters</p>
                </div>

                <!-- Image URL Input -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Background Image URL (Optional)</label>
                    <input type="url" id="imageUrl" name="imageUrl" placeholder="https://example.com/image.jpg"
                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:outline-none focus:border-purple-600 transition">
                    <p class="text-sm text-gray-500 mt-1">Use an image from your blog post or any public URL</p>
                </div>

                <!-- Platform Selection -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-4">Select Platforms</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-600 hover:bg-purple-50 transition">
                            <input type="checkbox" name="platforms" value="facebook" checked class="w-4 h-4 text-purple-600">
                            <span class="ml-3 font-medium text-gray-700">Facebook</span>
                        </label>
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-600 hover:bg-purple-50 transition">
                            <input type="checkbox" name="platforms" value="twitter" checked class="w-4 h-4 text-purple-600">
                            <span class="ml-3 font-medium text-gray-700">Twitter/X</span>
                        </label>
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-600 hover:bg-purple-50 transition">
                            <input type="checkbox" name="platforms" value="instagram" checked class="w-4 h-4 text-purple-600">
                            <span class="ml-3 font-medium text-gray-700">Instagram</span>
                        </label>
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-600 hover:bg-purple-50 transition">
                            <input type="checkbox" name="platforms" value="linkedin" class="w-4 h-4 text-purple-600">
                            <span class="ml-3 font-medium text-gray-700">LinkedIn</span>
                        </label>
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-600 hover:bg-purple-50 transition">
                            <input type="checkbox" name="platforms" value="pinterest" class="w-4 h-4 text-purple-600">
                            <span class="ml-3 font-medium text-gray-700">Pinterest</span>
                        </label>
                        <label class="flex items-center p-4 border-2 border-gray-300 rounded-lg cursor-pointer hover:border-purple-600 hover:bg-purple-50 transition">
                            <input type="checkbox" name="platforms" value="tiktok" class="w-4 h-4 text-purple-600">
                            <span class="ml-3 font-medium text-gray-700">TikTok</span>
                        </label>
                    </div>
                </div>

                <!-- Generate Button -->
                <div class="flex gap-4">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-purple-600 to-pink-600 text-white font-bold py-4 rounded-lg hover:shadow-lg transition duration-200">
                        <span id="submitText">Generate Cards</span>
                        <span id="loadingSpinner" class="hidden ml-2 inline-block animate-spin">⏳</span>
                    </button>
                    <button type="reset" class="px-6 py-4 border-2 border-gray-300 text-gray-700 font-semibold rounded-lg hover:border-gray-400 transition">
                        Clear
                    </button>
                </div>
            </form>
        </div>

        <!-- Results Section -->
        <div id="resultsSection" class="hidden">
            <h2 class="text-3xl font-bold text-gray-900 mb-8">Generated Cards</h2>
            <div id="cardsContainer" class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Cards will be inserted here -->
            </div>
        </div>

        <!-- Error Message -->
        <div id="errorMessage" class="hidden bg-red-50 border-2 border-red-200 rounded-lg p-6 mb-8">
            <p class="text-red-700 font-semibold" id="errorText"></p>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<script>
const platformInfo = {
    facebook: { width: 1200, height: 630, name: 'Facebook', desc: '1200x630px' },
    twitter: { width: 1024, height: 512, name: 'Twitter/X', desc: '1024x512px' },
    instagram: { width: 1080, height: 1080, name: 'Instagram', desc: '1080x1080px (Square)' },
    linkedin: { width: 1200, height: 627, name: 'LinkedIn', desc: '1200x627px' },
    pinterest: { width: 1000, height: 1500, name: 'Pinterest', desc: '1000x1500px (Tall)' },
    tiktok: { width: 1080, height: 1920, name: 'TikTok', desc: '1080x1920px (Vertical)' }
};

// Auto-fill form when blog post is selected
document.getElementById('postSelect').addEventListener('change', async function() {
    if (!this.value) return;

    try {
        const response = await fetch(`get_post_data.php?id=${this.value}`);
        const data = await response.json();

        if (data.success) {
            document.getElementById('title').value = data.title;
            document.getElementById('excerpt').value = data.excerpt;
            if (data.thumbnail) {
                document.getElementById('imageUrl').value = data.thumbnail;
            }
        }
    } catch (error) {
        console.error('Error loading post data:', error);
    }
});

// Form submission
document.getElementById('generatorForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const title = document.getElementById('title').value.trim();
    const excerpt = document.getElementById('excerpt').value.trim();
    const imageUrl = document.getElementById('imageUrl').value.trim();
    const platforms = Array.from(document.querySelectorAll('input[name="platforms"]:checked')).map(el => el.value);

    // Validation
    if (!title) {
        showError('Please enter a title');
        return;
    }

    if (platforms.length === 0) {
        showError('Please select at least one platform');
        return;
    }

    // Show loading state
    document.getElementById('submitText').textContent = 'Generating...';
    document.getElementById('loadingSpinner').classList.remove('hidden');
    document.getElementById('errorMessage').classList.add('hidden');

    try {
        const cardsContainer = document.getElementById('cardsContainer');
        cardsContainer.innerHTML = '';

        for (const platform of platforms) {
            const formData = new FormData();
            formData.append('platform', platform);
            formData.append('title', title);
            formData.append('excerpt', excerpt);
            formData.append('imageUrl', imageUrl);

            const response = await fetch('social_media_generator.php', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                const card = createCardElement(platform, result.image, result.dimensions);
                cardsContainer.appendChild(card);
            } else {
                console.error(`Error generating ${platform} card:`, result.error);
            }
        }

        document.getElementById('resultsSection').classList.remove('hidden');
        window.scrollTo({ top: document.getElementById('resultsSection').offsetTop - 100, behavior: 'smooth' });

    } catch (error) {
        showError('Error generating cards: ' + error.message);
    } finally {
        document.getElementById('submitText').textContent = 'Generate Cards';
        document.getElementById('loadingSpinner').classList.add('hidden');
    }
});

function createCardElement(platform, imageData, dimensions) {
    const info = platformInfo[platform];
    const card = document.createElement('div');
    card.className = 'bg-white rounded-xl shadow-lg overflow-hidden';
    card.innerHTML = `
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 p-4">
            <h3 class="text-lg font-bold text-white">${info.name}</h3>
            <p class="text-purple-100 text-sm">${info.desc}</p>
        </div>
        <div class="p-6">
            <div class="mb-4 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center" style="max-height: 300px;">
                <img src="${imageData}" alt="${platform} card" class="max-w-full max-h-full object-contain">
            </div>
            <div class="flex gap-3">
                <a href="${imageData}" download="${platform}-share-card.jpg" class="flex-1 bg-purple-600 text-white font-semibold py-2 rounded-lg hover:bg-purple-700 transition text-center">
                    Download
                </a>
                <button onclick="copyToClipboard('${imageData}')" class="flex-1 bg-gray-200 text-gray-700 font-semibold py-2 rounded-lg hover:bg-gray-300 transition">
                    Copy Image
                </button>
            </div>
        </div>
    `;
    return card;
}

function showError(message) {
    document.getElementById('errorText').textContent = message;
    document.getElementById('errorMessage').classList.remove('hidden');
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function copyToClipboard(imageData) {
    fetch(imageData)
        .then(res => res.blob())
        .then(blob => {
            navigator.clipboard.write([
                new ClipboardItem({ 'image/jpeg': blob })
            ]).then(() => {
                alert('Image copied to clipboard!');
            }).catch(err => {
                alert('Failed to copy image');
            });
        });
}
</script>

</body>
</html>
