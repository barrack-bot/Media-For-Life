# Social Media Card Generator & Blog Share Image Generator

## Overview

This feature set provides professional-grade tools for creating optimized social media share images for your blog posts. It includes:

1. **Social Media Card Generator** - Create platform-specific share cards
2. **Blog Share Image Generator** - Enhanced blog post sharing with beautiful generated images
3. **Automatic Image Generation** - Server-side image generation using PHP GD library

## Features

### 1. Social Media Card Generator (`share-generator.php`)

A dedicated page where users can create optimized share images for multiple platforms simultaneously.

**Supported Platforms:**
- **Facebook** (1200x630px) - Optimized for news feed sharing
- **Twitter/X** (1024x512px) - Perfect for tweet cards
- **Instagram** (1080x1080px) - Square format for feed posts
- **LinkedIn** (1200x627px) - Professional network sharing
- **Pinterest** (1000x1500px) - Tall vertical format for pins
- **TikTok** (1080x1920px) - Full vertical video format

**Features:**
- Auto-fill from existing blog posts
- Custom title and excerpt input
- Optional background image upload
- Batch generation for multiple platforms
- Download individual cards
- Copy to clipboard functionality
- Real-time preview

### 2. Blog Share Image Generator (`social_media_generator.php`)

Server-side PHP script that generates platform-specific images with:
- Gradient backgrounds (fallback)
- Background image support
- Platform-specific layouts and styling
- Text wrapping and formatting
- Media For Life branding
- Professional typography

### 3. Blog Post Data Helper (`get_post_data.php`)

Utility endpoint that retrieves blog post information for auto-filling the generator form.

**Returns:**
- Post title
- Excerpt (first 200 characters)
- Thumbnail image URL

## Installation & Setup

### Prerequisites

- PHP 7.4+
- GD Library enabled in PHP
- MySQL database with blog posts

### Checking GD Library

To verify GD is enabled, create a test file:

```php
<?php
if (extension_loaded('gd')) {
    echo "GD Library is installed!";
} else {
    echo "GD Library is NOT installed!";
}
?>
```

### File Structure

```
public/
├── share-generator.php           # Main UI for card generation
├── social_media_generator.php    # Backend image generation
├── get_post_data.php            # Post data retrieval API
└── blog.php                      # Updated with share generator link
```

## Usage

### For End Users

1. **Navigate to Share Generator**
   - Click "Create Share Cards" button on the blog page
   - Or visit `/public/share-generator.php`

2. **Select a Blog Post (Optional)**
   - Choose from dropdown to auto-fill title, excerpt, and image
   - Or manually enter custom content

3. **Customize Content**
   - Edit title (max 100 characters)
   - Add excerpt/description (max 300 characters)
   - Provide background image URL (optional)

4. **Select Platforms**
   - Check boxes for desired platforms
   - Default: Facebook, Twitter, Instagram

5. **Generate & Download**
   - Click "Generate Cards"
   - Preview generated images
   - Download individual cards
   - Copy to clipboard for direct sharing

### For Developers

#### Generating Images Programmatically

```php
// POST request to social_media_generator.php
$data = [
    'platform' => 'facebook',  // facebook, twitter, instagram, linkedin, pinterest, tiktok
    'title' => 'Your Article Title',
    'excerpt' => 'Brief description...',
    'imageUrl' => 'https://example.com/image.jpg',  // optional
    'postId' => 123  // optional
];

// Returns JSON with base64 encoded image
{
    "success": true,
    "image": "data:image/jpeg;base64,...",
    "platform": "facebook",
    "dimensions": "1200x630"
}
```

#### Retrieving Post Data

```php
// GET request to get_post_data.php?id=123
// Returns:
{
    "success": true,
    "title": "Post Title",
    "excerpt": "First 200 characters...",
    "thumbnail": "path/to/image.jpg"
}
```

## Platform-Specific Designs

### Facebook (1200x630px)
- Branding box on left side
- Title and excerpt on right
- Professional layout with clear hierarchy
- Bottom website branding

### Twitter/X (1024x512px)
- Top purple bar with branding
- Large title and excerpt
- Hashtag footer
- Compact, attention-grabbing design

### Instagram (1080x1080px)
- Centered square format
- Top branding
- Large title and excerpt
- Bottom call-to-action
- Perfect for feed posts

### LinkedIn (1200x627px)
- Professional top bar
- Clear title and excerpt
- Call-to-action for blog
- Corporate styling

### Pinterest (1000x1500px)
- Tall vertical format
- Top branding bar
- Large title for visibility
- Bottom call-to-action bar
- Optimized for pin discovery

### TikTok (1080x1920px)
- Full vertical video format
- Top branding with emoji
- Centered content
- Bottom dark overlay with CTA
- Hashtags and engagement focus

## Customization

### Modifying Designs

Edit the rendering functions in `social_media_generator.php`:

```php
function renderFacebookCard(&$image, $width, $height, $title, $excerpt, $white, $purple, $darkGray) {
    // Customize layout here
}
```

### Changing Colors

Update color allocation in the main script:

```php
$purple = imagecolorallocate($image, 147, 51, 234);
$pink = imagecolorallocate($image, 236, 72, 153);
```

### Adding Logos

Use `imagecopy()` or `imagecopyresampled()` to add PNG/JPEG logos:

```php
$logo = imagecreatefrompng('logo.png');
imagecopyresampled($image, $logo, $x, $y, 0, 0, $width, $height, 
                   imagesx($logo), imagesy($logo));
```

## Troubleshooting

### GD Library Not Available

**Error:** "GD library not available"

**Solution:**
1. Check PHP configuration: `php -m | grep gd`
2. For XAMPP: Enable in `php.ini` - uncomment `;extension=gd`
3. Restart Apache

### Image Generation Fails

**Error:** "Failed to create image"

**Solution:**
1. Check server memory limit: `ini_get('memory_limit')`
2. Increase if needed: `ini_set('memory_limit', '256M');`
3. Verify file permissions on temp directory

### Background Image Not Loading

**Error:** Image doesn't appear in generated card

**Solution:**
1. Verify image URL is publicly accessible
2. Check CORS headers if loading from external domain
3. Ensure image format is supported (JPEG, PNG, GIF)
4. Check file size (recommend < 5MB)

### Text Rendering Issues

**Problem:** Text appears cut off or misaligned

**Solution:**
1. Adjust font size in rendering functions
2. Modify `drawWrappedText()` parameters
3. Check character encoding in title/excerpt

## Performance Optimization

### Image Caching

Add caching headers to `social_media_generator.php`:

```php
header('Cache-Control: public, max-age=86400');
header('ETag: ' . md5($imageData));
```

### Batch Generation

For multiple images, implement queue system:

```php
// Generate images asynchronously
for ($i = 0; $i < count($platforms); $i++) {
    // Process each platform
}
```

### Memory Management

For large images, use streaming:

```php
// Instead of ob_start()
imagejpeg($image, 'php://output', 90);
```

## Integration with Blog Page

The blog page (`blog.php`) includes:

1. **Share Generator Link** in hero section
2. **Share Buttons** on featured post
3. **Share Buttons** on each blog card
4. **Web Share API** fallback for native sharing

## API Reference

### POST `/public/social_media_generator.php`

**Parameters:**
- `platform` (string, required) - Platform identifier
- `title` (string, required) - Card title
- `excerpt` (string, optional) - Card description
- `imageUrl` (string, optional) - Background image URL
- `postId` (integer, optional) - Associated post ID

**Response:**
```json
{
    "success": true,
    "image": "data:image/jpeg;base64,...",
    "platform": "facebook",
    "dimensions": "1200x630"
}
```

### GET `/public/get_post_data.php`

**Parameters:**
- `id` (integer, required) - Post ID

**Response:**
```json
{
    "success": true,
    "title": "Post Title",
    "excerpt": "First 200 characters of content...",
    "thumbnail": "path/to/thumbnail.jpg"
}
```

## Best Practices

1. **Image Optimization**
   - Use high-quality source images (min 1200px width)
   - Keep file sizes under 5MB
   - Use JPEG for photos, PNG for graphics

2. **Text Content**
   - Keep titles under 100 characters
   - Use clear, compelling excerpts
   - Include relevant hashtags

3. **Branding**
   - Maintain consistent colors across platforms
   - Include website URL/branding
   - Use high-contrast text

4. **Testing**
   - Preview on each platform before sharing
   - Test with different content lengths
   - Verify on mobile devices

## Future Enhancements

Potential improvements:
- [ ] Custom font support
- [ ] Logo/watermark upload
- [ ] Template library
- [ ] Batch scheduling
- [ ] Analytics tracking
- [ ] A/B testing variants
- [ ] Video thumbnail generation
- [ ] QR code integration

## Support

For issues or feature requests:
1. Check troubleshooting section
2. Review server logs
3. Verify GD library installation
4. Test with sample content

## License

This feature is part of Media For Life platform.
