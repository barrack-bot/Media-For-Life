// Updated JavaScript for social share modal with thumbnail support

// Store share data globally
let currentShareData = {
    title: '',
    url: '',
    excerpt: '',
    imageUrl: '',
    postId: ''
};

function openSocialShareModal(title, url, excerpt, imageUrl = '', postId = '') {
    currentShareData = {
        title: decodeURIComponent(title),
        url: url,
        excerpt: decodeURIComponent(excerpt),
        imageUrl: imageUrl,
        postId: postId
    };

    // Update visual preview with proper formatting
    updateVisualPreview();

    // Show modal
    document.getElementById('socialShareModal').classList.remove('hidden');
}

function updateVisualPreview() {
    const titleElement = document.getElementById('previewTitle');
    const excerptElement = document.getElementById('previewExcerpt');
    const thumbnailElement = document.getElementById('previewThumbnail');
    
    // Set title and excerpt with proper text formatting
    titleElement.textContent = currentShareData.title;
    excerptElement.textContent = currentShareData.excerpt;
    
    // Handle thumbnail image
    if (currentShareData.imageUrl && currentShareData.imageUrl !== '') {
        thumbnailElement.src = currentShareData.imageUrl;
        thumbnailElement.onerror = function() {
            // If thumbnail fails to load, create a placeholder
            this.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgdmlld0JveD0iMCAwIDEyOCAxMjgiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMjgiIGhlaWdodD0iMTI4IiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik00OCA1NkM0OCA1MC40NzczIDUyLjQ3NzMgNDYgNTggNDZDNjMuNTIyNyA0NiA2OCA1MC40NzczIDY4IDU2QzY4IDYxLjUyMjcgNjMuNTIyNyA2NiA1OCA2NkM1Mi40NzczIDY2IDQ4IDYxLjUyMjcgNDggNTZaIiBmaWxsPSI5Q0EzQUYiLz4KPHBhdGggZD0iTTI0IDg4TDQwIDY0TDcyIDk2TDg0IDgwTDk2IDkyTDg0IDEwNEw0OCA2OEwyNCA4OFoiIGZpbGw9IiY5Q0EzQUYiLz4KPC9zdmc+';
        };
    } else {
        // Use placeholder if no image provided
        thumbnailElement.src = 'data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgdmlld0JveD0iMCAwIDEyOCAxMjgiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIxMjgiIGhlaWdodD0iMTI4IiBmaWxsPSIjRjNGNEY2Ii8+CjxwYXRoIGQ9Ik00OCA1NkM0OCA1MC40NzczIDUyLjQ3NzMgNDYgNTggNDZDNjMuNTIyNyA0NiA2OCA1MC40NzczIDY4IDU2QzY4IDYxLjUyMjcgNjMuNTIyNyA2NiA1OCA2NkM1Mi40NzczIDY2IDQ4IDYxLjUyMjcgNDggNTZaIiBmaWxsPSI5Q0EzQUYiLz4KPHBhdGggZD0iTTI0IDg4TDQwIDY0TDcyIDk2TDg0IDgwTDk2IDkyTDg0IDEwNEw0OCA2OEwyNCA4OFoiIGZpbGw9IiY5Q0EzQUYiLz4KPC9zdmc+';
    }
}

function closeSocialShareModal() {
    document.getElementById('socialShareModal').classList.add('hidden');
}

// Include all the existing sharing functions...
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
