<?php
/**
 * Social Share Modal Component
 * Provides enhanced social media sharing with image support
 */
?>

<!-- Social Share Modal -->
<div id="socialShareModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-lg shadow-2xl max-w-2xl w-full max-h-96 overflow-y-auto">
        <!-- Header -->
        <div class="sticky top-0 bg-gradient-to-r from-purple-600 to-pink-600 text-white p-6 flex justify-between items-center">
            <h3 class="text-xl font-bold">Share This Article</h3>
            <button onclick="closeSocialShareModal()" class="text-white hover:text-gray-200 transition">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- Share Options -->
        <div class="p-6">
            <!-- Social Media Buttons Grid -->
            <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-6">
                <!-- WhatsApp -->
                <button onclick="shareToWhatsApp()" class="flex flex-col items-center justify-center p-4 rounded-lg border-2 border-green-500 hover:bg-green-50 transition duration-200 group">
                    <svg class="w-8 h-8 text-green-600 mb-2 group-hover:scale-110 transition" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                    </svg>
                    <span class="text-sm font-semibold text-gray-700">WhatsApp</span>
                </button>

                <!-- Facebook -->
                <button onclick="shareToFacebook()" class="flex flex-col items-center justify-center p-4 rounded-lg border-2 border-blue-600 hover:bg-blue-50 transition duration-200 group">
                    <svg class="w-8 h-8 text-blue-600 mb-2 group-hover:scale-110 transition" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    <span class="text-sm font-semibold text-gray-700">Facebook</span>
                </button>

                <!-- Twitter -->
                <button onclick="shareToTwitter()" class="flex flex-col items-center justify-center p-4 rounded-lg border-2 border-blue-400 hover:bg-blue-50 transition duration-200 group">
                    <svg class="w-8 h-8 text-blue-400 mb-2 group-hover:scale-110 transition" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417a9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                    </svg>
                    <span class="text-sm font-semibold text-gray-700">Twitter/X</span>
                </button>

                <!-- LinkedIn -->
                <button onclick="shareToLinkedIn()" class="flex flex-col items-center justify-center p-4 rounded-lg border-2 border-blue-700 hover:bg-blue-50 transition duration-200 group">
                    <svg class="w-8 h-8 text-blue-700 mb-2 group-hover:scale-110 transition" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.225 0z"/>
                    </svg>
                    <span class="text-sm font-semibold text-gray-700">LinkedIn</span>
                </button>

                <!-- Telegram -->
                <button onclick="shareToTelegram()" class="flex flex-col items-center justify-center p-4 rounded-lg border-2 border-blue-500 hover:bg-blue-50 transition duration-200 group">
                    <svg class="w-8 h-8 text-blue-500 mb-2 group-hover:scale-110 transition" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.16.16-.295.295-.605.295l.213-3.053 5.56-5.023c.242-.213-.054-.328-.373-.115l-6.869 4.332-2.97-.924c-.644-.203-.658-.644.136-.953l11.593-4.47c.537-.196 1.006.128.832.941z"/>
                    </svg>
                    <span class="text-sm font-semibold text-gray-700">Telegram</span>
                </button>

                <!-- Copy Link -->
                <button onclick="copyShareLink()" class="flex flex-col items-center justify-center p-4 rounded-lg border-2 border-gray-400 hover:bg-gray-50 transition duration-200 group">
                    <svg class="w-8 h-8 text-gray-600 mb-2 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <span class="text-sm font-semibold text-gray-700">Copy Link</span>
                </button>
            </div>

            <!-- Share Preview -->
            <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                <p class="text-sm text-gray-600 mb-3"><strong>Preview:</strong></p>
                <div id="sharePreviewWrapper" class="bg-white rounded-lg shadow-md overflow-hidden max-w-2xl mx-auto">
                    <div class="flex bg-gradient-to-r from-purple-600 to-pink-700">
                        <!-- Left Column: Article Details -->
                        <div class="flex-1 p-6 text-white">
                            <div class="inline-block bg-white bg-opacity-20 text-white text-xs px-3 py-1 rounded-full mb-4" id="previewCategory">Inspirational</div>
                            <h2 class="text-2xl font-bold mb-3 line-clamp-3" id="previewTitle"></h2>
                            <p class="text-purple-100 text-sm mb-4 line-clamp-4" id="previewExcerpt"></p>
                            <div class="flex items-center space-x-4 text-xs text-purple-200">
                                <div class="flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M10 12a2 2 0 100-4 2 2 0 000 4z"/><path fill-rule="evenodd" d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z" clip-rule="evenodd"/></svg><span id="previewViews">1 views</span></div>
                                <div class="flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3.172 5.172a4 4 0 015.656 0L10 6.343l1.172-1.171a4 4 0 115.656 5.656L10 17.657l-6.828-6.829a4 4 0 010-5.656z" clip-rule="evenodd"/></svg><span id="previewLikes">1 likes</span></div>
                                <div class="flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10c0 3.866-3.582 7-8 7a8.841 8.841 0 01-4.083-.98L2 17l1.338-3.123C2.493 12.767 2 11.434 2 10c0-3.866 3.582-7 8-7s8 3.134 8 7zM7 9H5v2h2V9zm8 0h-2v2h2V9zM9 9h2v2H9V9z" clip-rule="evenodd"/></svg><span id="previewComments">1 comments</span></div>
                                <div class="flex items-center"><svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z" clip-rule="evenodd"/></svg><span id="previewDate">Dec 9, 2025</span></div>
                            </div>
                        </div>
                        <!-- Right Column: Thumbnail -->
                        <div class="w-1/3 bg-cover bg-center" id="previewThumbnail">
                            <img src="" alt="" class="hidden" id="previewThumbnailImg">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Store share data globally
let currentShareData = {
    title: '',
    url: '',
    excerpt: '',
    imageUrl: '',
    postId: '',
    category: 'Inspirational', // Default category
    views: 0,
    likes: 0,
    comments: 0,
    date: new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
};

function openSocialShareModal(title, url, excerpt, imageUrl = '', postId = '', category = 'Inspirational', views = 0, likes = 0, comments = 0, date = '') {
    currentShareData = {
        title: decodeURIComponent(title.replace(/\+/g, ' ')),
        url: url,
        excerpt: decodeURIComponent(excerpt.replace(/\+/g, ' ')),
        imageUrl: imageUrl,
        postId: postId,
        category: category,
        views: views,
        likes: likes,
        comments: comments,
        date: date ? new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : new Date().toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
    };

    updateSharePreview();
    document.getElementById('socialShareModal').classList.remove('hidden');
}

function updateSharePreview() {
    document.getElementById('previewTitle').textContent = currentShareData.title;
    document.getElementById('previewExcerpt').textContent = currentShareData.excerpt;
    document.getElementById('previewCategory').textContent = currentShareData.category;
    document.getElementById('previewViews').textContent = `${currentShareData.views} views`;
    document.getElementById('previewLikes').textContent = `${currentShareData.likes} likes`;
    document.getElementById('previewComments').textContent = `${currentShareData.comments} comments`;
    document.getElementById('previewDate').textContent = currentShareData.date;

    const thumbnailDiv = document.getElementById('previewThumbnail');
    if (currentShareData.imageUrl) {
        thumbnailDiv.style.backgroundImage = `url('${currentShareData.imageUrl}')`;
    } else {
        thumbnailDiv.style.backgroundImage = 'none'; // Or a default placeholder image
    }
}

function closeSocialShareModal() {
    document.getElementById('socialShareModal').classList.add('hidden');
}

// All other share functions (shareToWhatsApp, shareToFacebook, etc.) remain the same.

async function shareToWhatsApp() {
    const text = `
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✨ MEDIA FOR LIFE ✨
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

📖 ${currentShareData.title}

${currentShareData.excerpt}

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
🙏 Inspiring Faith & Purpose 🙏

🔗 Read Full Article:
${currentShareData.url}

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
💫 #MediaForLife
💫 #Faith #Inspiration #ChristianLiving
💫 #PurposeDriven #SpiritualGrowth

✨ Discover more at Media For Life ✨
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
`.trim();

    // Try to share with image
    try {
        const cardImageUrl = `generate_share_card.php?title=${encodeURIComponent(currentShareData.title)}&excerpt=${encodeURIComponent(currentShareData.excerpt)}&thumbnail=${encodeURIComponent(currentShareData.imageUrl)}&id=${currentShareData.postId}`;
        
        const imageResponse = await fetch(cardImageUrl);
        if (imageResponse.ok) {
            const imageBlob = await imageResponse.blob();
            const imageFile = new File([imageBlob], 'share-card.png', { type: 'image/png' });
            
            // Use Web Share API if available
            if (navigator.share && navigator.canShare({ files: [imageFile] })) {
                await navigator.share({
                    title: currentShareData.title,
                    text: text,
                    files: [imageFile]
                });
                closeSocialShareModal();
                return;
            }
        }
    } catch (error) {
        console.log('Image sharing failed, falling back to text only:', error);
    }

    // Fallback to text-only WhatsApp share
    const encodedText = encodeURIComponent(text);
    window.open(`https://wa.me/?text=${encodedText}`, '_blank');
    closeSocialShareModal();
}

function shareToFacebook() {
    window.open(`https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(currentShareData.url)}`, '_blank', 'width=600,height=400');
    closeSocialShareModal();
}

function shareToTwitter() {
    const text = `✨ ${currentShareData.title}

${currentShareData.excerpt}

🙏 Inspiring faith & purpose for your spiritual journey

#MediaForLife #Faith #Inspiration #ChristianLiving #SpiritualGrowth`;
    const encodedText = encodeURIComponent(text);
    window.open(`https://twitter.com/intent/tweet?text=${encodedText}&url=${encodeURIComponent(currentShareData.url)}`, '_blank', 'width=600,height=400');
    closeSocialShareModal();
}

function shareToLinkedIn() {
    window.open(`https://www.linkedin.com/sharing/share-offsite/?url=${encodeURIComponent(currentShareData.url)}`, '_blank', 'width=600,height=400');
    closeSocialShareModal();
}

function shareToTelegram() {
    const text = `
✨ MEDIA FOR LIFE ✨

📖 ${currentShareData.title}

${currentShareData.excerpt}

🙏 Inspiring Faith & Purpose

🔗 Read Full Article:
${currentShareData.url}

#MediaForLife #Faith #Inspiration #ChristianLiving
`.trim();
    const encodedText = encodeURIComponent(text);
    window.open(`https://t.me/share/url?url=${encodeURIComponent(currentShareData.url)}&text=${encodedText}`, '_blank');
    closeSocialShareModal();
}

function copyShareLink() {
    const shareText = `
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
✨ MEDIA FOR LIFE ✨
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

📖 ${currentShareData.title}

${currentShareData.excerpt}

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
🙏 Inspiring Faith & Purpose 🙏

🔗 Read Full Article:
${currentShareData.url}

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
💫 #MediaForLife
💫 #Faith #Inspiration #ChristianLiving
💫 #PurposeDriven #SpiritualGrowth

✨ Discover more at Media For Life ✨
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
`.trim();

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(shareText).then(() => {
            showShareNotification('Copied to clipboard!', 'green');
            closeSocialShareModal();
        }).catch(() => {
            fallbackCopy(shareText);
        });
    } else {
        fallbackCopy(shareText);
    }
}

function fallbackCopy(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();

    try {
        document.execCommand('copy');
        showShareNotification('Copied to clipboard!', 'green');
        closeSocialShareModal();
    } catch (err) {
        showShareNotification('Failed to copy. Please try again.', 'red');
    }

    document.body.removeChild(textArea);
}

function showShareNotification(message, color) {
    const notification = document.createElement('div');
    const bgColor = color === 'green' ? 'bg-green-500' : 'bg-red-500';
    notification.className = `fixed top-4 right-4 ${bgColor} text-white px-6 py-3 rounded-lg shadow-lg z-50 font-semibold`;
    notification.textContent = message;
    document.body.appendChild(notification);
    setTimeout(() => notification.remove(), 3000);
}

// Close modal when clicking outside
document.addEventListener('click', function(event) {
    const modal = document.getElementById('socialShareModal');
    if (event.target === modal) {
        closeSocialShareModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape') {
        closeSocialShareModal();
    }
});
</script>
