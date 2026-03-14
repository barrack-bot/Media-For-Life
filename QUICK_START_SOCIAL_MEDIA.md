# Quick Start Guide - Social Media Card Generator

## What's New?

Your Media For Life platform now includes a powerful **Social Media Card Generator** that creates professional-looking share images optimized for different social media platforms.

## Features at a Glance

✅ **6 Platform Support**
- Facebook (1200x630px)
- Twitter/X (1024x512px)
- Instagram (1080x1080px)
- LinkedIn (1200x627px)
- Pinterest (1000x1500px)
- TikTok (1080x1920px)

✅ **Smart Features**
- Auto-fill from existing blog posts
- Custom title & excerpt input
- Optional background image
- Batch generation
- Download & copy to clipboard

✅ **Professional Design**
- Platform-specific layouts
- Media For Life branding
- Gradient backgrounds
- Text wrapping & formatting

## How to Access

### Option 1: From Navigation Menu
1. Click **"Share Cards"** in the main navigation menu
2. You'll be taken to the generator page

### Option 2: From Blog Page
1. Go to **Blog** page
2. Click **"Create Share Cards"** button in the hero section
3. Or click **"Share"** button on any blog post

### Option 3: Direct URL
Visit: `/public/share-generator.php`

## How to Use

### Step 1: Select Content
- **Option A:** Choose a blog post from dropdown (auto-fills title, excerpt, image)
- **Option B:** Manually enter title and excerpt

### Step 2: Customize
- **Title:** Up to 100 characters
- **Excerpt:** Up to 300 characters
- **Image:** Optional background image URL

### Step 3: Choose Platforms
Check the platforms where you want to share:
- Facebook ✓ (default)
- Twitter/X ✓ (default)
- Instagram ✓ (default)
- LinkedIn
- Pinterest
- TikTok

### Step 4: Generate
Click **"Generate Cards"** button

### Step 5: Download or Share
- **Download:** Click "Download" to save as JPG
- **Copy:** Click "Copy Image" to copy to clipboard
- **Share:** Use the image on your social media

## Example Workflow

```
1. Go to Blog page
   ↓
2. Click "Create Share Cards"
   ↓
3. Select blog post: "Finding Peace in Chaos"
   ↓
4. Auto-filled with:
   - Title: "Finding Peace in Chaos"
   - Excerpt: "Learn how to find inner peace..."
   - Image: Blog thumbnail
   ↓
5. Select platforms: Facebook, Instagram, Pinterest
   ↓
6. Click "Generate Cards"
   ↓
7. Download 3 optimized images
   ↓
8. Share on social media!
```

## Tips for Best Results

### Title Tips
- Keep it under 100 characters
- Use compelling, action-oriented language
- Include relevant keywords
- Avoid all caps (except for emphasis)

**Good Examples:**
- "5 Ways to Strengthen Your Faith Daily"
- "Finding Peace in Uncertain Times"
- "Transform Your Life Through Prayer"

**Avoid:**
- "BLOG POST ABOUT FAITH AND STUFF"
- "Check this out!!!!!!"
- Very long titles that get cut off

### Excerpt Tips
- Use first 200 characters of your blog post
- Make it compelling and clear
- Include a call-to-action
- Avoid special characters that may not render

**Good Examples:**
- "Discover practical strategies to deepen your spiritual journey and find lasting peace in your daily life."
- "Learn the power of gratitude and how it can transform your perspective on life's challenges."

### Image Tips
- Use high-quality images (min 1200px width)
- Ensure good contrast for text readability
- Avoid overly busy backgrounds
- Test with different images to see what works best

## Platform-Specific Tips

### Facebook
- Best for longer content
- Great for detailed excerpts
- Professional layout
- Good for sharing articles

### Twitter/X
- Compact design
- Perfect for quick shares
- Great for trending topics
- Use relevant hashtags

### Instagram
- Square format
- Visually centered
- Great for feed posts
- Use with caption

### LinkedIn
- Professional appearance
- Best for business/thought leadership
- Formal tone recommended
- Great for B2B sharing

### Pinterest
- Tall vertical format
- Highly discoverable
- Great for driving traffic
- Use descriptive titles

### TikTok
- Full vertical video format
- Trendy, modern design
- Great for younger audience
- Use trending hashtags

## Troubleshooting

### "GD library not available"
**Problem:** Server doesn't have GD library enabled
**Solution:** Contact your hosting provider to enable PHP GD extension

### Image not generating
**Problem:** Background image URL is invalid
**Solution:** 
- Verify URL is publicly accessible
- Try a different image
- Leave image field empty (uses gradient background)

### Text appears cut off
**Problem:** Title or excerpt too long
**Solution:**
- Shorten title (max 100 chars)
- Shorten excerpt (max 300 chars)
- Use simpler language

### Can't download image
**Problem:** Browser blocking download
**Solution:**
- Check browser download settings
- Try "Copy Image" instead
- Use different browser

## Advanced Features

### Batch Generation
Generate cards for multiple platforms at once:
1. Select multiple platforms
2. Click "Generate Cards"
3. All images generated simultaneously
4. Download each individually

### Custom Content
Don't need to use blog posts:
1. Leave "Select Blog Post" empty
2. Enter custom title and excerpt
3. Add any image URL
4. Generate cards

### Image Optimization
- JPG format for best compatibility
- 90% quality for file size
- Optimized for all platforms
- Ready to share immediately

## Integration with Blog

The blog page now includes:

1. **Share Generator Link** - Easy access from blog hero
2. **Share Buttons** - On featured post and all blog cards
3. **Quick Share** - Share individual posts directly
4. **Web Share API** - Native sharing on supported devices

## File Structure

```
public/
├── share-generator.php              # Main UI
├── social_media_generator.php       # Image generation
├── get_post_data.php               # Post data API
└── blog.php                         # Updated with links
```

## API Endpoints

### Generate Image
```
POST /public/social_media_generator.php
Parameters:
- platform: facebook|twitter|instagram|linkedin|pinterest|tiktok
- title: Your title (required)
- excerpt: Your excerpt (optional)
- imageUrl: Image URL (optional)
```

### Get Post Data
```
GET /public/get_post_data.php?id=123
Returns: title, excerpt, thumbnail
```

## Best Practices

1. **Consistency**
   - Use same branding across platforms
   - Maintain consistent messaging
   - Keep visual style aligned

2. **Testing**
   - Preview on each platform
   - Test with different content
   - Check on mobile devices

3. **Optimization**
   - Use high-quality images
   - Keep text concise
   - Include calls-to-action

4. **Scheduling**
   - Generate cards before publishing
   - Schedule posts in advance
   - Track engagement

## Support & Documentation

For detailed information, see:
- `SOCIAL_MEDIA_GENERATOR_README.md` - Full documentation
- `social_media_generator.php` - Source code
- `share-generator.php` - Frontend code

## Next Steps

1. ✅ Visit the Share Generator page
2. ✅ Try generating a card from an existing blog post
3. ✅ Download and preview the images
4. ✅ Share on your social media
5. ✅ Track engagement and adjust content

## Questions?

If you encounter any issues:
1. Check the troubleshooting section above
2. Review the full documentation
3. Verify GD library is enabled
4. Check server error logs

---

**Happy sharing! 🎉**

Create beautiful, professional social media cards and grow your audience!
