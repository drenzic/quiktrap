# ✓ Kwiktrap Landing Page - Testing Checklist

Use this checklist to test your Kwiktrap implementation.

## Before Testing

- [ ] Ona theme is activated
- [ ] Page created with "Kwiktrap Landing Page" template
- [ ] Page is published (not draft)

## Test 1: Page Loads

- [ ] Navigate to the Kwiktrap page URL
- [ ] Page loads without errors
- [ ] You see the hero section with headline
- [ ] No PHP errors displayed
- [ ] No white screen of death

## Test 2: CSS Styling

- [ ] Hero section has purple gradient background
- [ ] Text is readable and styled correctly
- [ ] Buttons are visible and styled (blue primary, white secondary)
- [ ] Sections have proper spacing
- [ ] Value grid shows 4 columns on desktop
- [ ] Steps are numbered with circular badges
- [ ] Form section has purple gradient background

## Test 3: Images

**If images show broken:**
- Images appear as broken icons
- This is expected until you upload them
- Continue testing other features

**If images show correctly:**
- [ ] Hero image displays
- [ ] Front diagram displays
- [ ] Side diagram displays
- [ ] Images are not distorted
- [ ] Images load reasonably fast

## Test 4: Responsive Design

**Desktop (> 1200px)**
- [ ] Value grid shows 4 columns
- [ ] Hero CTAs are side by side
- [ ] Media pair shows 2 images side by side
- [ ] Form is centered with max width

**Tablet (768px - 1199px)**
- [ ] Value grid shows 2 columns
- [ ] Layout adjusts properly
- [ ] Images stack or resize appropriately

**Mobile (< 768px)**
- [ ] Value grid shows 1 column
- [ ] Hero CTAs stack vertically
- [ ] Media pair images stack vertically
- [ ] Form is full width with padding
- [ ] Text is readable
- [ ] Buttons are tappable (not too small)

## Test 5: Navigation & Links

- [ ] "Request a Pilot" button scrolls to form smoothly
- [ ] "See the product" link functions (may need a destination page)
- [ ] "Product Details" button works
- [ ] "Data & certifications" link works
- [ ] Smooth scroll behavior works

## Test 6: Form Functionality

**Form appears:**
- [ ] Form is visible in the pilot section
- [ ] All 5 fields are present (name, email, city, basins, notes)
- [ ] Submit button is visible

**Form validation:**
- [ ] Try submitting empty form - should show validation errors
- [ ] Try invalid email - should show error
- [ ] Try negative number in basins field - should show error

**Form submission:**
- [ ] Fill out form with test data:
  - Name: Test User
  - Email: your-email@example.com
  - City: Test City
  - Basins: 10
  - Notes: This is a test submission
- [ ] Click Submit
- [ ] Form submits without errors
- [ ] Page redirects or shows success message
- [ ] Check your WordPress admin email for notification

**Email notification check:**
- [ ] Email received at WordPress admin email
- [ ] Email subject is correct
- [ ] Email contains all form data
- [ ] Reply-To is set to submitter's email

**Database check:**
- [ ] Go to phpMyAdmin or database viewer
- [ ] Find table `wp_kwiktrap_pilots`
- [ ] Your test submission is recorded
- [ ] All fields are populated correctly
- [ ] Timestamp is correct

## Test 7: Browser Compatibility

Test in multiple browsers:
- [ ] Chrome (Windows)
- [ ] Chrome (Mac)
- [ ] Firefox
- [ ] Safari (Mac/iOS)
- [ ] Edge
- [ ] Mobile Safari (iPhone)
- [ ] Mobile Chrome (Android)

Check for:
- Layout issues
- CSS rendering problems
- Form submission works
- Smooth scroll works

## Test 8: Console Errors

Open browser developer tools (F12):
- [ ] Check Console tab - no JavaScript errors
- [ ] Check Network tab - all resources load (CSS, images)
- [ ] Check for 404 errors
- [ ] CSS file loads correctly (`kwiktrap.css`)

## Test 9: Performance

- [ ] Page loads in < 3 seconds
- [ ] No layout shift during load
- [ ] Images load progressively (lazy loading)
- [ ] Smooth scrolling is smooth (no jank)
- [ ] Form submits quickly

## Test 10: SEO & Meta

View page source (right-click → View Page Source):
- [ ] Schema.org JSON-LD is present in source
- [ ] Product schema includes correct data
- [ ] Page has proper title tag
- [ ] Meta tags are present (if using SEO plugin)

## Common Issues & Solutions

### Template doesn't appear in dropdown
**Solution:** 
- Make sure `page-kwiktrap.php` is in `/wp-content/themes/ona/`
- Verify the file has `Template Name: Kwiktrap Landing Page` at the top
- Try switching themes and switching back

### CSS not loading / page looks unstyled
**Solution:**
- Check that `kwiktrap.css` exists in `/wp-content/themes/ona/assets/css/`
- Clear browser cache (Ctrl+Shift+R)
- Clear WordPress cache
- Check browser console for 404 errors
- Verify functions.php modifications are in place

### Images don't show (broken icons)
**Solution:**
- This is normal - you need to upload images to `/wp-content/uploads/kwiktrap/`
- Run the placeholder download script
- Or upload your own images with exact file names

### Form doesn't submit / shows error
**Solution:**
- Check that functions.php has the form handler code
- Verify nonce is being generated (view page source, look for `kwiktrap_nonce`)
- Check PHP error logs
- Test email settings in WordPress (Settings → General)
- Try installing an SMTP plugin

### Success message doesn't show
**Solution:**
- Check that you're redirected to a URL with `?kwiktrap_success=1`
- Check browser console for JavaScript errors
- Try testing form submission while logged in as admin

### Database table not created
**Solution:**
- Submit the form once (this creates the table)
- Check database permissions
- Manually create table using SQL provided in docs
- Check PHP error logs for database errors

### Page redirects to 404
**Solution:**
- Go to Settings → Permalinks and click Save (flush rewrite rules)
- Make sure page is published, not draft
- Check page slug doesn't conflict with existing page

## Test Results

Date Tested: _______________

**Overall Status:** 
- [ ] All tests passed ✅
- [ ] Some issues found (document below)
- [ ] Major issues blocking launch

**Issues Found:**
```
_________________________________________________________________

_________________________________________________________________

_________________________________________________________________
```

**Next Steps:**
```
_________________________________________________________________

_________________________________________________________________

_________________________________________________________________
```

---

Once all tests pass, you're ready to:
1. Upload real images
2. Update content as needed
3. Go live! 🚀

