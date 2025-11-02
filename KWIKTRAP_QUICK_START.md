# 🚀 Kwiktrap Landing Page - Quick Start

Your Kwiktrap landing page has been successfully implemented! Here's how to get it up and running.

## ✅ What's Been Installed

- ✅ Custom WordPress PHP page template (`page-kwiktrap.php`)
- ✅ Beautiful, responsive CSS styling (`kwiktrap.css`)
- ✅ Form submission handler with email notifications
- ✅ Database storage for pilot requests
- ✅ Image directory structure
- ✅ Complete documentation

## 🎯 3-Step Setup

### Step 1️⃣: Create the WordPress Page

1. Go to WordPress Admin → **Pages** → **Add New**
2. Title: "Kwiktrap" (or your preferred name)
3. In the right sidebar, look for **Page Attributes** → **Template**
4. Select **"Kwiktrap Landing Page"** from the dropdown
5. Click **Publish**
6. Note the page URL

**Note:** If you don't see the template option, make sure the Ona theme is activated and refresh the page.

### Step 2️⃣: Add Images

**Option A: Use Placeholder Images (for testing)**

Windows users:
```cmd
cd wp-content\uploads\kwiktrap
download-placeholders.bat
```

Mac/Linux users:
```bash
cd wp-content/uploads/kwiktrap
./download-placeholders.sh
```

**Option B: Upload Your Own Images**

Upload these 3 files to `wp-content/uploads/kwiktrap/`:
- `kwiktrap-hero.jpg` (1800x1200px) - Hero section
- `diagram-front.png` (800x800px) - Front view diagram
- `diagram-side.png` (800x800px) - Side view diagram

### Step 3️⃣: Test the Form

1. Visit your new Kwiktrap page
2. Scroll to "Request a Pilot" section
3. Submit a test form
4. Check your WordPress admin email for the notification

## 🎨 Customization

### Change Colors

Edit: `wp-content/themes/ona/assets/css/kwiktrap.css`

Look for these CSS variables (around line 8):
```css
--primary-color: #2563eb;     /* Change main color */
--primary-hover: #1d4ed8;     /* Change hover color */
```

### Change Content

Edit: `wp-content/themes/ona/templates/page-kwiktrap.html`

All text content can be edited directly in this file.

### Change Form Email Recipient

Edit: `wp-content/themes/ona/functions.php`

Find line ~341 and change:
```php
$to = get_option('admin_email'); // Change to your email
```

## 📧 Where Form Data Goes

1. **Email** → Sent to WordPress admin email
2. **Database** → Stored in table `wp_kwiktrap_pilots`

To view submissions, use a database viewer or run this SQL:
```sql
SELECT * FROM wp_kwiktrap_pilots ORDER BY submitted_at DESC;
```

## 📁 File Locations

```
wp-content/
├── themes/ona/
│   ├── page-kwiktrap.php                  ← Page template
│   ├── assets/css/kwiktrap.css            ← Styling
│   └── functions.php                      ← Form handler (modified)
│
└── uploads/kwiktrap/
    ├── kwiktrap-hero.jpg                  ← Upload this
    ├── diagram-front.png                  ← Upload this
    ├── diagram-side.png                   ← Upload this
    ├── README.md                          ← Image guide
    ├── download-placeholders.bat          ← Windows helper
    └── download-placeholders.sh           ← Mac/Linux helper
```

## 🔧 Troubleshooting

**Template not showing?**
- Make sure Ona theme is active
- Refresh WordPress (clear cache if using caching plugin)

**CSS not loading?**
- Clear browser cache (Ctrl+Shift+R or Cmd+Shift+R)
- Clear WordPress cache

**Images not displaying?**
- Check file names match exactly (case-sensitive)
- Verify files are in `/wp-content/uploads/kwiktrap/`

**Form not working?**
- Test SMTP plugin if emails aren't sending
- Check WordPress Settings → General → Email

## 📚 Full Documentation

For detailed information, see:
- **KWIKTRAP_IMPLEMENTATION_GUIDE.md** - Complete guide with all features
- **wp-content/uploads/kwiktrap/README.md** - Image specifications

## 🎉 You're Ready!

Your Kwiktrap landing page is fully functional and ready to use. The design is:
- ✅ Fully responsive (mobile, tablet, desktop)
- ✅ SEO optimized with Schema.org markup
- ✅ Fast loading with optimized CSS
- ✅ Form submission with database storage
- ✅ Professional, modern design

Just add your images and you're good to go! 🚀

---

**Need Help?** Check the troubleshooting section or refer to KWIKTRAP_IMPLEMENTATION_GUIDE.md

