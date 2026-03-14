# Testing Guide - Social Media Card Generator

## Pre-Testing Checklist

### System Requirements
- [ ] PHP 7.4+ installed
- [ ] GD Library enabled in PHP
- [ ] MySQL database running
- [ ] XAMPP/Web server running
- [ ] At least one blog post in database

### Verification Steps

```bash
# Check PHP version
php -v

# Check GD Library
php -r "echo extension_loaded('gd') ? 'GD Enabled' : 'GD Disabled';"

# Check PHP syntax
php -l public/share-generator.php
php -l public/social_media_generator.php
php -l public/get_post_data.php
```

## Testing Scenarios

### Test 1: Access Share Generator Page

**Steps:**
1. Open browser
2. Navigate to `http://localhost/Media%20For%20Life/public/share-generator.php`
3. Verify page loads without errors

**Expected Results:**
- ✅ Page loads successfully
- ✅ Form displays correctly
- ✅ Blog post dropdown populated
- ✅ All input fields visible
- ✅ Platform checkboxes visible
- ✅ Generate button visible

**Troubleshooting:**
- If page doesn't load: Check PHP error logs
- If dropdown empty: Verify blog posts exist in database
- If styling broken: Check Tailwind CSS is loaded

---

### Test 2: Auto-Fill from Blog Post

**Steps:**
1. Open share generator page
2. Click blog post dropdown
3. Select a blog post
4. Verify fields auto-populate

**Expected Results:**
- ✅ Title field populated
- ✅ Excerpt field populated
- ✅ Image URL populated (if thumbnail exists)
- ✅ No errors in console

**Test Data:**
- Use existing blog post with title, content, and thumbnail

**Troubleshooting:**
- If fields don't populate: Check `get_post_data.php` endpoint
- If image URL wrong: Verify thumbnail path in database
- If excerpt missing: Check blog post has content

---

### Test 3: Manual Content Entry

**Steps:**
1. Leave blog post dropdown empty
2. Enter custom title: "Test Article Title"
3. Enter custom excerpt: "This is a test excerpt for social media sharing"
4. Enter image URL: `https://via.placeholder.com/1200x630`
5. Click Generate

**Expected Results:**
- ✅ Form accepts input
- ✅ No validation errors
- ✅ Images generate successfully
- ✅ All platforms show in results

**Troubleshooting:**
- If validation fails: Check character limits (title 100, excerpt 300)
- If image doesn't load: Verify URL is publicly accessible
- If generation fails: Check browser console for errors

---

### Test 4: Single Platform Generation

**Steps:**
1. Clear any previous selections
2. Check only "Facebook" platform
3. Enter title and excerpt
4. Click Generate

**Expected Results:**
- ✅ Only Facebook card generated
- ✅ Correct dimensions (1200x630)
- ✅ Image displays in preview
- ✅ Download button works

**Verification:**
- Right-click image > Properties
- Verify dimensions are 1200x630px

---

### Test 5: Multi-Platform Generation

**Steps:**
1. Check all 6 platforms
2. Enter title and excerpt
3. Click Generate
4. Wait for all images to generate

**Expected Results:**
- ✅ All 6 cards generate
- ✅ Each has correct dimensions:
  - Facebook: 1200x630
  - Twitter: 1024x512
  - Instagram: 1080x1080
  - LinkedIn: 1200x627
  - Pinterest: 1000x1500
  - TikTok: 1080x1920
- ✅ All images display correctly
- ✅ No errors in console

**Performance Check:**
- Total generation time should be < 10 seconds

---

### Test 6: Download Functionality

**Steps:**
1. Generate cards for any platform
2. Click "Download" button
3. Verify file downloads

**Expected Results:**
- ✅ File downloads successfully
- ✅ Filename format: `{platform}-share-card.jpg`
- ✅ File is valid JPEG image
- ✅ File size 50-150KB

**Verification:**
- Open downloaded file in image viewer
- Verify image displays correctly
- Check file properties

---

### Test 7: Copy to Clipboard

**Steps:**
1. Generate cards
2. Click "Copy Image" button
3. Paste in image editor (e.g., Paint, Photoshop)

**Expected Results:**
- ✅ Success message appears
- ✅ Image copies to clipboard
- ✅ Can paste in image editor
- ✅ Image quality maintained

**Note:** Clipboard functionality requires HTTPS or localhost

---

### Test 8: Form Validation

**Test 8a: Empty Title**
- Leave title empty
- Click Generate
- Expected: Error message "Please enter a title"

**Test 8b: No Platforms Selected**
- Clear all platform checkboxes
- Click Generate
- Expected: Error message "Please select at least one platform"

**Test 8c: Long Title**
- Enter title > 100 characters
- Expected: Input field limits to 100 chars

**Test 8d: Long Excerpt**
- Enter excerpt > 300 characters
- Expected: Input field limits to 300 chars

---

### Test 9: Image Quality

**Steps:**
1. Generate cards with and without background image
2. Compare quality and appearance

**Expected Results:**
- ✅ With background: Image visible, text readable
- ✅ Without background: Gradient background, text clear
- ✅ Text properly formatted and wrapped
- ✅ Branding visible on all cards

**Visual Checks:**
- [ ] Text is readable
- [ ] Colors are vibrant
- [ ] Layout is balanced
- [ ] Branding is prominent
- [ ] No text cutoff

---

### Test 10: Error Handling

**Test 10a: Invalid Image URL**
- Enter invalid image URL
- Generate cards
- Expected: Cards generate with gradient background (fallback)

**Test 10b: Network Error**
- Disconnect internet
- Try to generate
- Expected: Graceful error message

**Test 10c: Server Error**
- Temporarily disable GD library
- Try to generate
- Expected: Clear error message about GD library

---

### Test 11: Navigation Integration

**Steps:**
1. Go to blog page
2. Verify "Create Share Cards" button visible
3. Click button
4. Verify redirects to share generator

**Expected Results:**
- ✅ Button visible in hero section
- ✅ Button is clickable
- ✅ Redirects to correct page
- ✅ No console errors

**Additional Checks:**
- [ ] Share buttons on featured post work
- [ ] Share buttons on blog cards work
- [ ] Navigation menu shows "Share Cards" link

---

### Test 12: Mobile Responsiveness

**Steps:**
1. Open share generator on mobile device
2. Test form on different screen sizes
3. Test image preview on mobile

**Expected Results:**
- ✅ Form is responsive
- ✅ Inputs are touch-friendly
- ✅ Images display properly
- ✅ Buttons are clickable
- ✅ No horizontal scrolling

**Test Devices:**
- [ ] iPhone (375px width)
- [ ] iPad (768px width)
- [ ] Android phone (360px width)
- [ ] Tablet (1024px width)

---

### Test 13: Browser Compatibility

**Steps:**
1. Test in different browsers
2. Verify functionality in each

**Browsers to Test:**
- [ ] Chrome/Edge (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Mobile Safari (iOS)
- [ ] Chrome Mobile (Android)

**Expected Results:**
- ✅ All features work
- ✅ Styling displays correctly
- ✅ No console errors
- ✅ Images generate properly

---

### Test 14: Database Integration

**Steps:**
1. Add new blog post to database
2. Refresh share generator
3. Verify new post appears in dropdown
4. Select and auto-fill

**Expected Results:**
- ✅ New post appears in dropdown
- ✅ Auto-fill works correctly
- ✅ All fields populate
- ✅ Image URL correct

**SQL Query to Test:**
```sql
SELECT id, title FROM posts ORDER BY created_at DESC LIMIT 5;
```

---

### Test 15: Performance Testing

**Steps:**
1. Generate single card - measure time
2. Generate 6 cards - measure total time
3. Monitor server resources

**Expected Results:**
- ✅ Single card: < 2 seconds
- ✅ 6 cards: < 10 seconds
- ✅ Memory usage stable
- ✅ No memory leaks

**Monitoring:**
- Use browser DevTools Network tab
- Check server resource usage
- Monitor PHP error logs

---

## Automated Testing

### PHP Syntax Check
```bash
php -l public/share-generator.php
php -l public/social_media_generator.php
php -l public/get_post_data.php
```

### API Testing with cURL

**Test Get Post Data:**
```bash
curl -X GET "http://localhost/Media%20For%20Life/public/get_post_data.php?id=1"
```

**Test Image Generation:**
```bash
curl -X POST "http://localhost/Media%20For%20Life/public/social_media_generator.php" \
  -d "platform=facebook&title=Test&excerpt=Test excerpt"
```

---

## Test Results Template

```
Test Date: _______________
Tester: ___________________
Environment: ______________

Test Results:
- Test 1 (Access Page): ☐ Pass ☐ Fail
- Test 2 (Auto-Fill): ☐ Pass ☐ Fail
- Test 3 (Manual Entry): ☐ Pass ☐ Fail
- Test 4 (Single Platform): ☐ Pass ☐ Fail
- Test 5 (Multi-Platform): ☐ Pass ☐ Fail
- Test 6 (Download): ☐ Pass ☐ Fail
- Test 7 (Copy): ☐ Pass ☐ Fail
- Test 8 (Validation): ☐ Pass ☐ Fail
- Test 9 (Image Quality): ☐ Pass ☐ Fail
- Test 10 (Error Handling): ☐ Pass ☐ Fail
- Test 11 (Navigation): ☐ Pass ☐ Fail
- Test 12 (Mobile): ☐ Pass ☐ Fail
- Test 13 (Browsers): ☐ Pass ☐ Fail
- Test 14 (Database): ☐ Pass ☐ Fail
- Test 15 (Performance): ☐ Pass ☐ Fail

Overall Status: ☐ Pass ☐ Fail

Issues Found:
1. ___________________________
2. ___________________________
3. ___________________________

Notes:
_____________________________
_____________________________
```

---

## Troubleshooting During Testing

### Issue: "GD library not available"
**Solution:**
1. Check PHP configuration: `php -i | grep -i gd`
2. Enable in php.ini: uncomment `;extension=gd`
3. Restart Apache/PHP-FPM

### Issue: Images not generating
**Solution:**
1. Check server memory: `ini_get('memory_limit')`
2. Increase if needed: `ini_set('memory_limit', '256M');`
3. Check temp directory permissions

### Issue: Text not rendering
**Solution:**
1. Verify font files exist
2. Check font path in code
3. Adjust font size if needed

### Issue: Download not working
**Solution:**
1. Check browser download settings
2. Verify MIME type headers
3. Try different browser

### Issue: Form not submitting
**Solution:**
1. Check JavaScript console for errors
2. Verify form validation logic
3. Check network tab for failed requests

---

## Sign-Off

- [ ] All tests passed
- [ ] No critical issues
- [ ] Documentation complete
- [ ] Ready for production

**Tested By:** _______________
**Date:** _______________
**Approved By:** _______________

---

## Additional Resources

- Full Documentation: `SOCIAL_MEDIA_GENERATOR_README.md`
- Quick Start Guide: `QUICK_START_SOCIAL_MEDIA.md`
- Implementation Summary: `IMPLEMENTATION_SUMMARY.md`
- Source Code: `public/share-generator.php`, `public/social_media_generator.php`

